<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestStatus extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status'      => ['required', 'in:pending,under_review,approved,scheduled,completed,cancelled,no_show'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
