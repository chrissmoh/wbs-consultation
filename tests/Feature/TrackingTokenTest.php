<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\ResearchTopic;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_track_and_confirmation_use_token(): void
    {
        $student = Student::create([
            'full_name' => 'Token Student',
            'email' => 'token.student@example.com',
            'program' => 'MBA',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'location_description' => 'Near city center',
        ]);

        $topic = ResearchTopic::create([
            'name' => 'Business Strategy',
            'is_active' => true,
        ]);

        $request = ConsultationRequest::create([
            'reference_number' => ConsultationRequest::generateReferenceNumber(),
            'student_id' => $student->id,
            'research_topic_id' => $topic->id,
            'research_stage' => 'Research Proposal',
            'research_title' => 'Token Security in Public Tracking',
            'consultation_purpose' => 'Need proposal guidance',
            'urgency_level' => 'medium',
            'cover_charges' => 'Yes',
            'communication_mode' => 'Email',
            'status' => 'pending',
        ]);

        $this->get(route('consultation.track', $request->public_token))->assertOk();
        $this->get(route('consultation.confirmation', $request->public_token))->assertOk();

        $this->get('/consultation/track/'.$request->reference_number)->assertNotFound();
    }
}
