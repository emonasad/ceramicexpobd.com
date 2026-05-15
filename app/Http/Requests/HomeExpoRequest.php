<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HomeExpoRequest extends FormRequest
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
            'introduction' => 'required|string',
            'countdownTitle' => 'required|string|max:255',
            'address' => 'required|string',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'videoLink' => 'required|url',
            'exhibitors' => 'required|integer',
            'visitors' => 'required|integer',
            'delegates' => 'required|integer',
            'exhibitArea' => 'required|integer',
            'brands' => 'required|integer',
            'countries' => 'required|integer',
        ];
    }

    public function messages()
    {
        return [
            'introduction.required' => 'The introduction field is required.',
            'countdownTitle.required' => 'The countdown title field is required.',
            'countdownTitle.max' => 'The countdown title may not be greater than 255 characters.',
            'address.required' => 'The address field is required.',
            'startDate.required' => 'The start date field is required.',
            'startDate.date' => 'The start date is not a valid date.',
            'endDate.required' => 'The end date field is required.',
            'endDate.date' => 'The end date is not a valid date.',
            'endDate.after_or_equal' => 'The end date must be a date after or equal to the start date.',
            'videoLink.required' => 'The video link field is required.',
            'videoLink.url' => 'The video link is not a valid URL.',
            'exhibitors.required' => 'The exhibitors field is required.',
            'exhibitors.integer' => 'The exhibitors field must be an integer.',
            'visitors.required' => 'The visitors field is required.',
            'visitors.integer' => 'The visitors field must be an integer.',
            'delegates.required' => 'The delegates field is required.',
            'delegates.integer' => 'The delegates field must be an integer.',
            'exhibitArea.required' => 'The exhibit area field is required.',
            'exhibitArea.integer' => 'The exhibit area field must be an integer.',
            'brands.required' => 'The brands field is required.',
            'brands.integer' => 'The brands field must be an integer.',
            'countries.required' => 'The countries field is required.',
            'countries.integer' => 'The countries field must be an integer.',
        ];
    }
}
