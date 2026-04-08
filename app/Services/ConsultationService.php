<?php

namespace App\Services;

use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Models\NotificationLog;
use App\Models\ResearchTopic;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class ConsultationService
{
    /** @var string[] */
    private array $schedulableStatuses = ['pending', 'under_review', 'approved'];

    /**
     * Create or update student and submit consultation request.
     */
    public function submitRequest(array $data): ConsultationRequest
    {
        return DB::transaction(function () use ($data) {
            $student = $this->findOrCreateStudent($data);
            $researchTopicId = $this->resolveResearchTopicId($data);

            $consultationRequest = ConsultationRequest::create([
                'reference_number' => ConsultationRequest::generateReferenceNumber(),
                'student_id' => $student->id,
                'research_topic_id' => $researchTopicId,
                'research_stage' => $data['research_stage'] ?? null,
                'research_title' => $data['research_title'],
                'consultation_purpose' => $data['consultation_purpose'],
                'current_chapter' => $data['current_chapter'] ?? null,
                'preferred_date' => $data['preferred_date'] ?? null,
                'preferred_time' => $data['preferred_time'] ?? null,
                'urgency_level' => $data['urgency_level'],
                'cover_charges' => $data['cover_charges'] ?? null,
                'communication_mode' => $data['communication_mode'] ?? null,
                'student_message' => $data['student_message'] ?? null,
                'status' => 'pending',
            ]);

            $this->sendLoggedNotification($consultationRequest, 'confirmation');
            $this->sendAdminSubmissionAlert($consultationRequest);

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
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'matric_number' => $data['matric_number'] ?? null,
                'program' => $data['program'],
                'region' => $data['region'] ?? null,
                'district' => $data['district'] ?? null,
                'location_description' => $data['location_description'] ?? null,
                'faculty' => $data['faculty'] ?? null,
                'university' => ($data['university'] === 'Other' && ! empty($data['university_other']))
                                     ? $data['university_other']
                                     : ($data['university'] ?? null),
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
            if (! in_array($consultationRequest->status, $this->schedulableStatuses, true)) {
                throw new \RuntimeException('This request cannot be scheduled in its current status.');
            }

            if ($consultationRequest->schedule) {
                throw new \RuntimeException('This request is already scheduled.');
            }

            $slot = ConsultationSlot::lockForUpdate()->findOrFail($data['consultation_slot_id']);

            if (! $slot->hasCapacity()) {
                throw new \RuntimeException('Selected slot is no longer available.');
            }

            if ($slot->slot_date && $slot->slot_date->isPast()) {
                throw new \RuntimeException('Cannot schedule using a past slot date.');
            }

            $schedule = ConsultationSchedule::create([
                'consultation_request_id' => $consultationRequest->id,
                'consultation_slot_id' => $slot->id,
                'consultant_name' => $data['consultant_name'] ?? null,
                'meeting_link' => $data['meeting_link'] ?? null,
                'status' => 'scheduled',
                'scheduled_by' => Auth::id(),
            ]);

            $slot->increment('booked_count');

            $consultationRequest->update([
                'status' => 'scheduled',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $this->sendLoggedNotification($consultationRequest->fresh(), 'status_update');

            return $schedule;
        });
    }

    /**
     * Mark a scheduled consultation as completed.
     */
    public function markCompleted(ConsultationSchedule $schedule, array $data = []): void
    {
        DB::transaction(function () use ($schedule, $data) {
            if ($schedule->status !== 'scheduled') {
                throw new \RuntimeException('Only scheduled consultations can be marked completed.');
            }

            $schedule->update([
                'status' => 'completed',
                'session_notes' => $data['session_notes'] ?? null,
                'outcome' => $data['outcome'] ?? null,
                'completed_at' => now(),
            ]);

            $schedule->consultationRequest->update(['status' => 'completed']);

            $this->sendLoggedNotification($schedule->consultationRequest, 'completion');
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
                'status' => 'cancelled',
                'admin_notes' => $reason,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $this->sendLoggedNotification($consultationRequest->fresh(), 'cancellation');
        });
    }

    /**
     * Create a notification log then immediately attempt delivery.
     */
    public function sendLoggedNotification(ConsultationRequest $request, string $type): void
    {
        $notification = $this->logNotification($request, $type);
        $this->sendNotificationEmail($notification);
    }

    /**
     * Soft-delete request safely while preserving schedule/slot integrity.
     */
    public function deleteRequestSafely(ConsultationRequest $consultationRequest): void
    {
        DB::transaction(function () use ($consultationRequest): void {
            if ($consultationRequest->schedule) {
                $slot = $consultationRequest->schedule->slot;
                if ($slot && $slot->booked_count > 0) {
                    $slot->decrement('booked_count');
                }

                $consultationRequest->schedule->update(['status' => 'cancelled']);
            }

            $consultationRequest->delete();
        });
    }

    /**
     * Log a notification entry (actual mail dispatched by event/listener or queue).
     */
    public function logNotification(ConsultationRequest $request, string $type): NotificationLog
    {
        $student = $request->student;

        $subjects = [
            'confirmation' => "Consultation Request Received – {$request->reference_number}",
            'reminder' => "Reminder: Your Consultation is Tomorrow – {$request->reference_number}",
            'status_update' => "Consultation Update – {$request->reference_number}",
            'cancellation' => "Consultation Cancelled – {$request->reference_number}",
            'completion' => "Consultation Completed – {$request->reference_number}",
        ];

        $bodies = [
            'confirmation' => "Dear {$student->full_name}, your consultation request has been received. Reference: {$request->reference_number}.",
            'reminder' => "Dear {$student->full_name}, your consultation is scheduled for tomorrow. Reference: {$request->reference_number}.",
            'status_update' => "Dear {$student->full_name}, the status of your consultation request {$request->reference_number} has been updated to: ".ucfirst(str_replace('_', ' ', $request->status)).'.',
            'cancellation' => "Dear {$student->full_name}, your consultation request {$request->reference_number} has been cancelled.",
            'completion' => "Dear {$student->full_name}, your consultation {$request->reference_number} has been completed. Thank you.",
        ];

        return NotificationLog::create([
            'consultation_request_id' => $request->id,
            'type' => $type,
            'channel' => 'email',
            'recipient_email' => $student->email,
            'recipient_name' => $student->full_name,
            'subject' => $subjects[$type] ?? 'WBS Consultation Notification',
            'body' => $bodies[$type] ?? '',
            'status' => 'pending',
        ]);
    }

    /**
     * Send a single notification email and persist send status.
     */
    private function sendNotificationEmail(NotificationLog $notification): void
    {
        $maxAttempts = 3;
        $attempt = 0;
        $lastError = null;

        while ($attempt < $maxAttempts) {
            $attempt++;

            try {
                Mail::raw($notification->body, function ($message) use ($notification): void {
                    $message->to($notification->recipient_email, $notification->recipient_name)
                        ->subject($notification->subject);
                });

                $notification->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'error_message' => null,
                ]);

                return;
            } catch (Throwable $e) {
                $lastError = $e->getMessage();
                // Tiny backoff for transient SMTP handshake/network hiccups.
                if ($attempt < $maxAttempts) {
                    usleep(250000);
                }
            }
        }

        $notification->update([
            'status' => 'failed',
            'error_message' => $lastError,
        ]);
    }

    /**
     * Notify admin inbox whenever a new request is submitted.
     */
    private function sendAdminSubmissionAlert(ConsultationRequest $request): void
    {
        $student = $request->student;
        $adminEmail = (string) config('wbs_contact.email');

        if ($adminEmail === '') {
            return;
        }

        $subject = "New Consultation Request – {$request->reference_number}";
        $body = "A new consultation request was submitted.\n\n"
            ."Reference: {$request->reference_number}\n"
            ."Student: {$student->full_name}\n"
            ."Email: {$student->email}\n"
            ."Program: {$student->program}\n"
            ."Urgency: ".ucfirst((string) $request->urgency_level)."\n"
            ."Status: ".ucfirst((string) $request->status)."\n";

        try {
            Mail::raw($body, function ($message) use ($adminEmail, $subject): void {
                $message->to($adminEmail)->subject($subject);
            });
        } catch (Throwable $e) {
            // Keep request flow successful even if alert email fails.
            Log::warning('Admin submission alert email failed', [
                'reference' => $request->reference_number,
                'email' => $adminEmail,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
