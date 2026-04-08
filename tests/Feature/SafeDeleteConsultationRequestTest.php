<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Models\ResearchTopic;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafeDeleteConsultationRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_scheduled_request_releases_slot_and_soft_deletes_request(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $student = Student::create([
            'full_name' => 'Delete Student',
            'email' => 'delete.student@example.com',
            'program' => 'MBA',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'location_description' => 'Near city center',
        ]);

        $topic = ResearchTopic::create([
            'name' => 'Delete Integrity Topic',
            'is_active' => true,
        ]);

        $request = ConsultationRequest::create([
            'reference_number' => ConsultationRequest::generateReferenceNumber(),
            'student_id' => $student->id,
            'research_topic_id' => $topic->id,
            'research_stage' => 'Research Proposal',
            'research_title' => 'Delete Integrity',
            'consultation_purpose' => 'Need help',
            'urgency_level' => 'medium',
            'cover_charges' => 'Yes',
            'communication_mode' => 'Email',
            'status' => 'scheduled',
        ]);

        $slot = ConsultationSlot::create([
            'slot_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'location' => 'Office',
            'capacity' => 5,
            'booked_count' => 1,
            'is_available' => true,
            'created_by' => $admin->id,
        ]);

        $schedule = ConsultationSchedule::create([
            'consultation_request_id' => $request->id,
            'consultation_slot_id' => $slot->id,
            'status' => 'scheduled',
            'scheduled_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.requests.destroy', $request))
            ->assertRedirect(route('admin.requests.index'));

        $slot->refresh();
        $schedule->refresh();

        $this->assertSame(0, $slot->booked_count);
        $this->assertSame('cancelled', $schedule->status);
        $this->assertSoftDeleted('consultation_requests', ['id' => $request->id]);
    }
}
