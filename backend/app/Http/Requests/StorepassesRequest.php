<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorepassesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'                          => ['required', 'string', 'max:255'],
            'slug'                          => ['required', 'string', 'max:255', 'unique:territories,slug'],
            'is_global'                     => ['required', 'boolean'],
            'price_category'                => ['nullable', 'string', 'size:1'],
            'description'                   => ['nullable', 'string'],
            'flag_path'                     => ['nullable', 'string', 'max:255'],
            'image_path'                    => ['nullable', 'string', 'max:255'],
            'requires_european_residency' => ['sometimes', 'boolean'],
        ];
    }
}
