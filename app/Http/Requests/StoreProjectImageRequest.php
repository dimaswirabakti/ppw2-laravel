<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreProjectImageRequest extends FormRequest
{
    public const MAX_IMAGES = 10;

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=800'],
            'caption' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return ['images.*' => 'Gambar'];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            /** @var Project $project */
            $project = $this->route('project');
            $incoming = count((array) $this->file('images'));
            $left = max(self::MAX_IMAGES - $project->images()->count(), 0);

            if ($incoming > $left) {
                $validator->errors()->add('images', 'Maksimal '.self::MAX_IMAGES." gambar per project. Sisa slot: {$left}.");
            }
        }];
    }
}
