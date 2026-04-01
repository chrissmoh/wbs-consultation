<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'slot_date'    => ['required', 'date', 'after_or_equal:today'],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'location'     => ['nullable', 'string', 'max:200'],
            'capacity'     => ['required', 'integer', 'min:1', 'max:20'],
            'is_available' => ['nullable', 'boolean'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ];
    }
}
