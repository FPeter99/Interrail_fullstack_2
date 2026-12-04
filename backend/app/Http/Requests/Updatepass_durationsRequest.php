<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Updatepass_durationsRequest extends FormRequest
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
            'pass_type'            => ['sometimes', 'required', Rule::in(['flexi', 'continuous'])],
            'travel_days'          => ['sometimes', 'nullable', 'integer', 'min:1', 'max:365'],
            'validity_period_days' => ['sometimes', 'required', 'integer', 'min:1', 'max:365'],
            'display_label'        => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
