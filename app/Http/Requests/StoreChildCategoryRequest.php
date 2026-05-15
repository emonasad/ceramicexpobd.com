<?php

namespace App\Http\Requests;

use App\Models\ChildCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreChildCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('child_category_create');
    }

    public function rules()
    {
        return [
            'category_id' => [
                'required',
                'integer',
            ],
            'sub_category_id' => [
                'required',
                'integer',
            ],
            'title' => [
                'string',
                'required',
            ],
            'slider_images' => [
                'array',
            ],
        ];
    }
}
