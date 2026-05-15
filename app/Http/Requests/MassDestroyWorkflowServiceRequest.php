<?php

namespace App\Http\Requests;

use App\Models\WorkflowService;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyWorkflowServiceRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('workflow_service_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:workflow_services,id',
        ];
    }
}
