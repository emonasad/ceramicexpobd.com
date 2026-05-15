<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExhibitorManualRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ex_manual_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'description.string' => 'The description must be a string.',
            'ex_manual_pdf.file' => 'The pdf must be a file.',
            'ex_manual_pdf.mimes' => 'The pdf must be a file of type: pdf.',
            'ex_manual_pdf.max' => 'The pdf may not be greater than 10MB.',
        ];
    }
}
