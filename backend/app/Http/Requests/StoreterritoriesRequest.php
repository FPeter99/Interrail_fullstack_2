<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreterritoriesRequest extends FormRequest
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
            'territory_id'     => ['required', 'integer', 'exists:territories,id'],
            'pass_duration_id' => ['required', 'integer', 'exists:pass_durations,id'],
            'age_category_id'  => ['required', 'integer', 'exists:age_categories,id'],
            'travel_class'     => ['required', Rule::in(['1st', '2nd'])],
            'price_eur'        => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ];
    }
}
