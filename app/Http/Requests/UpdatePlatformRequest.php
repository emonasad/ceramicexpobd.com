<?php

namespace App\Http\Requests;

use App\Models\Platform;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdatePlatformRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('platform_edit');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
            'phone' => [
                'string',
                'required',
            ],
            'extra_phone' => [
                'string',
                'nullable',
            ],
            'email' => [
                'required',
            ],
            'address' => [
                'required',
            ],
            'facebook_url' => [
                'string',
                'nullable',
            ],
            'linkedin_url' => [
                'string',
                'nullable',
            ],
            'youtube_url' => [
                'string',
                'nullable',
            ],
        ];
    }
}
