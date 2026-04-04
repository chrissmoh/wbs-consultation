<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConsultationRequestForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');
        if ($phone === null || trim((string) $phone) === '') {
            $this->merge(['phone' => null]);

            return;
        }

        $digits = preg_replace('/\D/', '', (string) $phone);
        if (str_starts_with($digits, '255') && strlen($digits) === 12) {
            // already 255 + 9 subscriber digits
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '255'.substr($digits, 1);
        } elseif (strlen($digits) === 9) {
            $digits = '255'.$digits;
        }

        $this->merge(['phone' => $digits]);
    }

    public function rules(): array
    {
        $tzRegions = config('tanzania_locations.regions', []);
        $regionKeys = array_keys($tzRegions);

        return [
            // Student information
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:filter,rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'regex:/^255[0-9]{9}$/'],
            'matric_number' => ['nullable', 'string', 'max:50'],
            'program' => ['required', 'string', 'max:150'],
            'region' => ['required', 'string', 'max:100', Rule::in($regionKeys)],
            'district' => [
                'required',
                'string',
                'max:150',
                function (string $attribute, mixed $value, \Closure $fail) use ($tzRegions): void {
                    $region = (string) $this->input('region');
                    $districts = $tzRegions[$region] ?? [];
                    if (! in_array((string) $value, $districts, true)) {
                        $fail('Please select a valid district for the chosen region.');
                    }
                },
            ],
            'location_description' => ['required', 'string', 'max:500'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'university' => ['required', 'string', 'max:200'],
            'university_other' => ['nullable', 'string', 'max:200', 'required_if:university,Other'],
            'supervisor_name' => ['nullable', 'string', 'max:150'],
            'enrollment_year' => ['nullable', 'integer', 'min:2000', 'max:'.(date('Y') + 1)],

            // Consultation details
            'research_topic_id' => ['nullable', 'exists:research_topics,id'],
            'research_stage' => ['required', 'string', 'max:100'],
            'research_title' => ['required', 'string', 'max:300'],
            'consultation_purpose' => ['required', 'string', 'max:2000'],
            'current_chapter' => ['nullable', 'string', 'max:500'],
            'preferred_date' => ['nullable', 'date', 'after:today'],
            'preferred_time' => ['nullable', 'in:morning,afternoon,evening'],
            'urgency_level' => ['required', 'in:low,medium,high'],
            'cover_charges' => ['required', 'in:Yes,No,Need more information'],
            'communication_mode' => ['required', 'in:Call,WhatsApp,Email'],
            'student_message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Phone must be country code 255 followed by 9 digits (e.g. 255712345678).',
            'program.required' => 'Please enter your Master\'s program.',
            'region.required' => 'Please select your region.',
            'region.in' => 'Please select a valid Tanzanian region.',
            'district.required' => 'Please select your district.',
            'location_description.required' => 'Please provide your exact location description.',
            'university.required' => 'Please select your university/institution.',
            'university_other.required_if' => 'Please specify your university or institution name.',
            'research_topic_id.exists' => 'The selected research topic is invalid.',
            'research_stage.required' => 'Please select your current research stage.',
            'research_title.required' => 'Please enter your research title.',
            'consultation_purpose.required' => 'Please describe what you need help with.',
            'preferred_date.after' => 'Preferred date must be a future date.',
            'urgency_level.required' => 'Please select urgency level.',
            'cover_charges.required' => 'Please select whether you can cover physical consultation charges.',
            'communication_mode.required' => 'Please select your preferred mode of communication.',
        ];
    }
}
