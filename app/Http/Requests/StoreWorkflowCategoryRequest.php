<?php

namespace App\Http\Requests;

use App\Models\WorkflowCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreWorkflowCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('workflow_category_create');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
        ];
    }
}
