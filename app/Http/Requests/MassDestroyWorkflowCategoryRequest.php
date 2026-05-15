<?php

namespace App\Http\Requests;

use App\Models\WorkflowCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyWorkflowCategoryRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('workflow_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:workflow_categories,id',
        ];
    }
}
