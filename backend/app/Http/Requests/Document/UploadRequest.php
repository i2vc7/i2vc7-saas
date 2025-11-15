<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class UploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'mimes:pdf,png,jpg,jpeg,doc,docx',
                'max:10240', // 10MB max
            ],
            'type' => [
                'nullable',
                'string',
                'in:invoice,receipt,purchase_order,expense_report,bank_statement,payroll,contract,other',
            ],
            'priority' => [
                'nullable',
                'integer',
                'min:1',
                'max:10',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please select a file to upload',
            'file.mimes' => 'Only PDF, PNG, JPG, DOC, and DOCX files are allowed',
            'file.max' => 'File size must not exceed 10MB',
        ];
    }
}
