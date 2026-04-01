<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'consultation_request_id' => ['required', 'exists:consultation_requests,id'],
            'consultation_slot_id'    => ['required', 'exists:consultation_slots,id'],
            'consultant_name'         => ['nullable', 'string', 'max:150'],
            'meeting_link'            => ['nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'consultation_slot_id.exists' => 'The selected time slot is invalid or no longer available.',
        ];
    }
}
