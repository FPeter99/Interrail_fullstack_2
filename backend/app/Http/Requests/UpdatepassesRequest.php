<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatepassesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'territory_id'     => ['sometimes', 'required', 'integer', 'exists:territories,id'],
            'pass_duration_id' => ['sometimes', 'required', 'integer', 'exists:pass_durations,id'],
            'age_category_id'  => ['sometimes', 'required', 'integer', 'exists:age_categories,id'],
            'travel_class'     => ['sometimes', 'required', 'in:1st,2nd'],
            'price_eur'        => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
        ];
    }
} 