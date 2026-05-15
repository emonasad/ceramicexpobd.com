<?php

namespace App\Http\Requests;

use App\Models\WorkflowCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateWorkflowCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('workflow_category_edit');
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
