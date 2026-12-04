<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateterritoriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $territoryId = $this->route('territory')?->id ?? $this->route('territory');

        return [
            'name'                          => ['sometimes', 'required', 'string', 'max:255'],
            'slug'                          => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('territories', 'slug')->ignore($territoryId),
            ],
            'is_global'                     => ['sometimes', 'required', 'boolean'],
            'price_category'                => ['sometimes', 'nullable', 'string', 'size:1'],
            'description'                   => ['sometimes', 'nullable', 'string'],
            'flag_path'                     => ['sometimes', 'nullable', 'string', 'max:255'],
            'image_path'                    => ['sometimes', 'nullable', 'string', 'max:255'],
            'requires_european_residency' => ['sometimes', 'boolean'],
        ];
    }
}