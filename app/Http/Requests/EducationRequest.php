<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('access-admin');
    }

    public function rules(): array
    {
        return [
            'institution' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:50'],
            'major' => ['nullable', 'string', 'max:150'],
            'start_year' => ['required', 'integer', 'between:1990,'.(date('Y') + 10)],
            'end_year' => ['nullable', 'integer', 'gte:start_year', 'max:'.(date('Y') + 10)],
        ];
    }
}
