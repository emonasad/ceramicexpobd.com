<?php

namespace App\Http\Requests;

use App\Models\Newslatter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateNewslatterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('newslatter_edit');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
            'images' => [
                'array',
            ],
            'tag_1' => [
                'string',
                'nullable',
            ],
            'tag_2' => [
                'string',
                'nullable',
            ],
        ];
    }
}
