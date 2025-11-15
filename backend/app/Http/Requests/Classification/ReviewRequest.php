<?php

namespace App\Http\Requests\Classification;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string', 'max:1000'],
            'corrections' => ['nullable', 'array'],
            'corrections.*.field_name' => ['required_with:corrections', 'string'],
            'corrections.*.new_value' => ['required_with:corrections', 'string'],
        ];
    }
}
