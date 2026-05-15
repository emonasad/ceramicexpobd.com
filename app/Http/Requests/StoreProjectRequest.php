<?php

namespace App\Http\Requests;

use App\Models\Project;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreProjectRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('project_create');
    }

    public function rules()
    {
        return [
            'category_id' => [
                'required',
                'integer',
            ],
            'title' => [
                'string',
                'required',
            ],
            'address' => [
                'string',
                'required',
            ],
            'description' => [
                'required',
            ],
            'featured_image' => [
                'required',
            ],
            'extra_image' => [
                'array',
            ],
        ];
    }
}
