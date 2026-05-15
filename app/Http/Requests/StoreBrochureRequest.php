<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrochureRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'brochure_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'brochure_pdf.file' => 'The pdf must be a file.',
            'brochure_pdf.mimes' => 'The pdf must be a file of type: pdf.',
            'brochure_pdf.max' => 'The pdf may not be greater than 10MB.',
        ];
    }
}
