<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectImageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'caption' => ['nullable', 'string', 'max:150'],
        ];
    }
}
