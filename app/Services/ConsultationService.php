<?php

namespace App\Services;

use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Models\NotificationLog;
use App\Models\ResearchTopic;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsultationService
{
    /**
     * Create or update student and submit consultation request.
     */
    public function submitRequest(array $data): ConsultationRequest
    {
        return DB::transaction(function () use ($data) {
            $student = $this->findOrCreateStudent($data);
            $researchTopicId = $this->resolveResearchTopicId($data);

            $consultationRequest = ConsultationRequest::create([
                'reference_number'     => ConsultationRequest::generateReferenceNumber(),
                'student_id'           => $student->id,
                'research_topic_id'    => $researchTopicId,
                'research_stage'       => $data['research_stage'] ?? null,
                'research_title'       => $data['research_title'],
                'consultation_purpose' => $data['consultation_purpose'],
                'current_chapter'      => $data['current_chapter'] ?? null,
                'preferred_date'       => $data['preferred_date'] ?? null,
                'preferred_time'       => $data['preferred_time'] ?? null,
                'urgency_level'        => $data['urgency_level'],
                'cover_charges'        => $data['cover_charges'] ?? null,
                'communication_mode'   => $data['communication_mode'] ?? null,
                'student_message'      => $data['student_message'] ?? null,
                'status'               => 'pending',
            ]);

            $this->logNotification($consultationRequest, 'confirmation');

            return $consultationRequest;
        });
    }

    /**
     * Find existing student by email or create a new record.
     */
    private function findOrCreateStudent(array $data): Student
    {
        return Student::updateOrCreate(
            ['email' => $data['email']],
            [
                'full_name'       => $data['full_name'],
                'phone'           => $data['phone'] ?? null,
                'matric_number'   => $data['matric_number'] ?? null,
                'program'         => $data['program'],
                'region'          => $data['region'] ?? null,
                'district'        => $data['district'] ?? null,
                'location_description' => $data['location_description'] ?? null,
                'faculty'         => $data['faculty'] ?? null,
                'university'      => $data['university'] ?? null,
                'supervisor_name' => $data['supervisor_name'] ?? null,
                'enrollment_year' => $data['enrollment_year'] ?? null,
            ]
        );
    }

    /**
     * If no topic is provided by form, use first active topic.
     */
    private function resolveResearchTopicId(array $data): int
    {
        if (! empty($data['research_topic_id'])) {
            return (int) $data['research_topic_id'];
        }

        $fallbackId = ResearchTopic::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->value('id');

        if (! $fallbackId) {
            throw new \RuntimeException('No active research topic configured.');
        }

        return (int) $fallbackId;
    }

    /**
     * Assign a consultation slot to a request and update related statuses.
     */
    public function scheduleRequest(ConsultationRequest $consultationRequest, array $data): ConsultationSchedule
    {
        return DB::transaction(function () use ($consultationRequest, $data) {
            $slot = ConsultationSlot::lockForUpdate()->findOrFail($data['consultation_slot_id']);

            if (! $slot->hasCapacity()) {
                throw new \RuntimeException('Selected slot is no longer available.');
            }

            $schedule = ConsultationSchedule::create([
                'consultation_request_id' => $consultationRequest->id,
                'consultation_slot_id'    => $slot->id,
                'consultant_name'         => $data['consultant_name'] ?? null,
                'meeting_link'            => $data['meeting_link'] ?? null,
                'status'                  => 'scheduled',
                'scheduled_by'            => Auth::id(),
            ]);

            $slot->increment('booked_count');

            $consultationRequest->update([
                'status'      => 'scheduled',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $this->logNotification($consultationRequest->fresh(), 'status_update');

            return $schedule;
        });
    }

    /**
     * Mark a scheduled consultation as completed.
     */
    public function markCompleted(ConsultationSchedule $schedule, array $data = []): void
    {
        DB::transaction(function () use ($schedule, $data) {
            $schedule->update([
                'status'       => 'completed',
                'session_notes' => $data['session_notes'] ?? null,
                'outcome'      => $data['outcome'] ?? null,
                'completed_at' => now(),
            ]);

            $schedule->consultationRequest->update(['status' => 'completed']);

            $this->logNotification($schedule->consultationRequest, 'completion');
        });
    }

    /**
     * Cancel a request, releasing its slot if scheduled.
     * Wraps everything in one transaction — do NOT update status outside before calling this.
     */
    public function cancelRequest(ConsultationRequest $consultationRequest, ?string $reason = null): void
    {
        DB::transaction(function () use ($consultationRequest, $reason) {
            if ($consultationRequest->schedule) {
                $slot = $consultationRequest->schedule->slot;
                if ($slot) {
                    $slot->decrement('booked_count');
                }
                $consultationRequest->schedule->update(['status' => 'cancelled']);
            }

            $consultationRequest->update([
                'status'      => 'cancelled',
                'admin_notes' => $reason,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $this->logNotification($consultationRequest->fresh(), 'cancellation');
        });
    }

    /**
     * Log a notification entry (actual mail dispatched by event/listener or queue).
     */
    public function logNotification(ConsultationRequest $request, string $type): NotificationLog
    {
        $student = $request->student;

        $subjects = [
            'confirmation'  => "Consultation Request Received – {$request->reference_number}",
            'reminder'      => "Reminder: Your Consultation is Tomorrow – {$request->reference_number}",
            'status_update' => "Consultation Update – {$request->reference_number}",
            'cancellation'  => "Consultation Cancelled – {$request->reference_number}",
            'completion'    => "Consultation Completed – {$request->reference_number}",
        ];

        $bodies = [
            'confirmation'  => "Dear {$student->full_name}, your consultation request has been received. Reference: {$request->reference_number}.",
            'reminder'      => "Dear {$student->full_name}, your consultation is scheduled for tomorrow. Reference: {$request->reference_number}.",
            'status_update' => "Dear {$student->full_name}, the status of your consultation request {$request->reference_number} has been updated to: " . ucfirst(str_replace('_', ' ', $request->status)) . ".",
            'cancellation'  => "Dear {$student->full_name}, your consultation request {$request->reference_number} has been cancelled.",
            'completion'    => "Dear {$student->full_name}, your consultation {$request->reference_number} has been completed. Thank you.",
        ];

        return NotificationLog::create([
            'consultation_request_id' => $request->id,
            'type'                    => $type,
            'channel'                 => 'email',
            'recipient_email'         => $student->email,
            'recipient_name'          => $student->full_name,
            'subject'                 => $subjects[$type] ?? 'WBS Consultation Notification',
            'body'                    => $bodies[$type] ?? '',
            'status'                  => 'pending',
        ]);
    }
}
