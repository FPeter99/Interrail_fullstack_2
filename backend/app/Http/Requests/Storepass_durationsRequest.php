<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Storepass_durationsRequest extends FormRequest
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
            'pass_type'            => ['required', Rule::in(['flexi', 'continuous'])],
            'travel_days'          => ['nullable', 'integer', 'min:1', 'max:365'],
            'validity_period_days' => ['required', 'integer', 'min:1', 'max:365'],
            'display_label'        => ['required', 'string', 'max:255'],
        ];
    }
}
