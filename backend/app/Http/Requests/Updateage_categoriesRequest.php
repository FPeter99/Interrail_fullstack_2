<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Updateage_categoriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('age_category')?->id ?? $this->route('age_category');

        return [
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('age_categories', 'code')->ignore($categoryId),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}