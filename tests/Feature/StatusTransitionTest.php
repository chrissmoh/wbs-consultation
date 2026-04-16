<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\ResearchTopic;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancelled_request_can_be_reopened_to_approved(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $student = Student::create([
            'full_name' => 'Status Transition Student',
            'email' => 'status.transition@example.com',
            'program' => 'MBA',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'location_description' => 'Near city center',
        ]);

        $topic = ResearchTopic::create([
            'name' => 'Status Transition Topic',
            'is_active' => true,
        ]);

        $request = ConsultationRequest::create([
            'reference_number' => ConsultationRequest::generateReferenceNumber(),
            'student_id' => $student->id,
            'research_topic_id' => $topic->id,
            'research_stage' => 'Research Proposal',
            'research_title' => 'Cancelled to Approved',
            'consultation_purpose' => 'Need reassessment',
            'urgency_level' => 'medium',
            'cover_charges' => 'Yes',
            'communication_mode' => 'Email',
            'status' => 'cancelled',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.requests.update-status', $request), [
                'status' => 'approved',
                'admin_notes' => 'Reopened after verification.',
            ])
            ->assertRedirect(route('admin.requests.show', $request))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('consultation_requests', [
            'id' => $request->id,
            'status' => 'approved',
        ]);
    }
}
