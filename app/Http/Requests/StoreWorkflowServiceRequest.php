<?php

namespace App\Http\Requests;

use App\Models\WorkflowService;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreWorkflowServiceRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('workflow_service_create');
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
        ];
    }
}
