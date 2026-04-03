<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class ConsultationRequestForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Student information
            'full_name'        => ['required', 'string', 'max:150'],
            'email'            => ['required', 'email', 'max:150'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'matric_number'    => ['nullable', 'string', 'max:50'],
            'program'          => ['required', 'string', 'max:150'],
            'region'           => ['required', 'string', 'max:100'],
            'district'         => ['required', 'string', 'max:100'],
            'location_description' => ['required', 'string', 'max:500'],
            'faculty'          => ['nullable', 'string', 'max:150'],
            'university'       => ['required', 'string', 'max:200'],
            'supervisor_name'  => ['nullable', 'string', 'max:150'],
            'enrollment_year'  => ['nullable', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],

            // Consultation details
            'research_topic_id'    => ['nullable', 'exists:research_topics,id'],
            'research_stage'       => ['required', 'string', 'max:100'],
            'research_title'       => ['required', 'string', 'max:300'],
            'consultation_purpose' => ['required', 'string', 'max:2000'],
            'current_chapter'      => ['nullable', 'string', 'max:500'],
            'preferred_date'       => ['nullable', 'date', 'after:today'],
            'preferred_time'       => ['nullable', 'in:morning,afternoon,evening'],
            'urgency_level'        => ['required', 'in:low,medium,high'],
            'cover_charges'        => ['required', 'in:Yes,No,Need more information'],
            'communication_mode'   => ['required', 'in:Call,WhatsApp,Email'],
            'student_message'      => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required'            => 'Please enter your full name.',
            'email.required'                => 'Please enter your email address.',
            'email.email'                   => 'Please enter a valid email address.',
            'program.required'              => 'Please enter your Master\'s program.',
            'region.required'               => 'Please enter your region.',
            'district.required'             => 'Please enter your district.',
            'location_description.required' => 'Please provide your exact location description.',
            'university.required'           => 'Please select your university/institution.',
            'research_topic_id.exists'      => 'The selected research topic is invalid.',
            'research_stage.required'       => 'Please select your current research stage.',
            'research_title.required'       => 'Please enter your research title.',
            'consultation_purpose.required' => 'Please describe what you need help with.',
            'preferred_date.after'          => 'Preferred date must be a future date.',
            'urgency_level.required'        => 'Please select urgency level.',
            'cover_charges.required'        => 'Please select whether you can cover physical consultation charges.',
            'communication_mode.required'   => 'Please select your preferred mode of communication.',
        ];
    }
}
