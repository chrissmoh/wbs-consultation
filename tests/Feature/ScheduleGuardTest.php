<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\ConsultationSlot;
use App\Models\ResearchTopic;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleGuardTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_schedule_cancelled_request(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $student = Student::create([
            'full_name' => 'Cancelled Student',
            'email' => 'cancelled.student@example.com',
            'program' => 'MBA',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'location_description' => 'Near city center',
        ]);

        $topic = ResearchTopic::create([
            'name' => 'Scheduling Guard Topic',
            'is_active' => true,
        ]);

        $request = ConsultationRequest::create([
            'reference_number' => ConsultationRequest::generateReferenceNumber(),
            'student_id' => $student->id,
            'research_topic_id' => $topic->id,
            'research_stage' => 'Research Proposal',
            'research_title' => 'Cancelled Request',
            'consultation_purpose' => 'Need help',
            'urgency_level' => 'medium',
            'cover_charges' => 'Yes',
            'communication_mode' => 'Email',
            'status' => 'cancelled',
        ]);

        $slot = ConsultationSlot::create([
            'slot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'location' => 'Office',
            'capacity' => 3,
            'booked_count' => 0,
            'is_available' => true,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'consultation_request_id' => $request->id,
                'consultation_slot_id' => $slot->id,
            ])
            ->assertSessionHasErrors('consultation_slot_id');

        $this->assertDatabaseMissing('consultation_schedules', [
            'consultation_request_id' => $request->id,
            'consultation_slot_id' => $slot->id,
        ]);
    }
}
