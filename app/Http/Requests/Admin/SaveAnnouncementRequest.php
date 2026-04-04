<?php

namespace App\Http\Requests\Admin;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'starts_at' => $this->filled('starts_at') ? $this->input('starts_at') : null,
            'ends_at' => $this->filled('ends_at') ? $this->input('ends_at') : null,
        ]);
    }

    public function rules(): array
    {
        $categories = array_keys(config('wbs_announcements.categories', []));

        return [
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:40', Rule::in($categories)],
            'publish_on_home' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', function (string $attribute, mixed $value, \Closure $fail) {
                if ($value === null || $value === '') {
                    return;
                }
                $start = $this->input('starts_at');
                if (! $start) {
                    return;
                }
                $tz = config('app.timezone');
                $endAt = Carbon::parse((string) $value, $tz);
                $startAt = Carbon::parse((string) $start, $tz);
                if ($endAt->lt($startAt)) {
                    $fail('The end must be on or after the start (visitors see the announcement through the end time).');
                }
            }],
        ];
    }

    /**
     * Interpret datetime-local values in the application timezone so
     * "today → tomorrow" matches what the server uses on the home page.
     */
    protected function passedValidation(): void
    {
        $tz = config('app.timezone');
        $merge = [];
        if ($this->filled('starts_at')) {
            $merge['starts_at'] = Carbon::parse((string) $this->input('starts_at'), $tz)
                ->timezone($tz)
                ->format('Y-m-d H:i:s');
        }
        if ($this->filled('ends_at')) {
            $merge['ends_at'] = Carbon::parse((string) $this->input('ends_at'), $tz)
                ->timezone($tz)
                ->format('Y-m-d H:i:s');
        }
        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter an announcement title.',
            'body.required' => 'Please enter the announcement message.',
            'category.required' => 'Please choose a category.',
            'category.in' => 'The selected category is not valid.',
        ];
    }
}
