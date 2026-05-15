<?php

namespace App\Http\Requests;

use App\Models\AboutService;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateAboutServiceRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('about_service_edit');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
            'description' => [
                'required',
            ],
            'image' => [
                'required',
            ],
        ];
    }
}
