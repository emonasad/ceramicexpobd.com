<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventDirectoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $eventDirectoryId = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'event_year' => 'required|digits:4|integer|unique:event_directories,event_year,' . $eventDirectoryId,
            'event_pdf' => ($eventDirectoryId ? 'nullable' : 'nullable') . '|file|mimes:pdf|max:30240',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'event_year.required' => 'The year field is required.',
            'event_year.digits' => 'The year must be exactly 4 digits.',
            'event_year.unique' => 'This year already exists in Event Directory.',
            'event_pdf.required' => 'The PDF field is required.',
            'event_pdf.file' => 'The PDF must be a valid file.',
            'event_pdf.mimes' => 'Only PDF files are allowed.',
            'event_pdf.max' => 'The PDF may not be greater than 10MB.',
        ];
    }
}
