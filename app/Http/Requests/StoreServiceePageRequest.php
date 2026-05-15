<?php

namespace App\Http\Requests;

use App\Models\ServiceePage;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreServiceePageRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('servicee_page_create');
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
            'banner_image' => [
                'string',
                'nullable',
            ],
        ];
    }
}
