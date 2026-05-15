<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyWorkflowServiceRequest;
use App\Http\Requests\StoreWorkflowServiceRequest;
use App\Http\Requests\UpdateWorkflowServiceRequest;
use App\Models\WorkflowCategory;
use App\Models\WorkflowService;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WorkflowServiceController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('workflow_service_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowServices = WorkflowService::with(['category'])->get();

        return view('admin.workflowServices.index', compact('workflowServices'));
    }

    public function create()
    {
        abort_if(Gate::denies('workflow_service_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = WorkflowCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.workflowServices.create', compact('categories'));
    }

    public function store(StoreWorkflowServiceRequest $request)
    {
        $workflowService = WorkflowService::create($request->all());

        return redirect()->route('admin.workflow-services.index');
    }

    public function edit(WorkflowService $workflowService)
    {
        abort_if(Gate::denies('workflow_service_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = WorkflowCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $workflowService->load('category');

        return view('admin.workflowServices.edit', compact('categories', 'workflowService'));
    }

    public function update(UpdateWorkflowServiceRequest $request, WorkflowService $workflowService)
    {
        $workflowService->update($request->all());

        return redirect()->route('admin.workflow-services.index');
    }

    public function show(WorkflowService $workflowService)
    {
        abort_if(Gate::denies('workflow_service_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowService->load('category');

        return view('admin.workflowServices.show', compact('workflowService'));
    }

    public function destroy(WorkflowService $workflowService)
    {
        abort_if(Gate::denies('workflow_service_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowService->delete();

        return back();
    }

    public function massDestroy(MassDestroyWorkflowServiceRequest $request)
    {
        $workflowServices = WorkflowService::find(request('ids'));

        foreach ($workflowServices as $workflowService) {
            $workflowService->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
