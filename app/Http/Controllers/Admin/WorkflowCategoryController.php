<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyWorkflowCategoryRequest;
use App\Http\Requests\StoreWorkflowCategoryRequest;
use App\Http\Requests\UpdateWorkflowCategoryRequest;
use App\Models\WorkflowCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WorkflowCategoryController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('workflow_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowCategories = WorkflowCategory::all();

        return view('admin.workflowCategories.index', compact('workflowCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('workflow_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.workflowCategories.create');
    }

    public function store(StoreWorkflowCategoryRequest $request)
    {
        $workflowCategory = WorkflowCategory::create($request->all());

        return redirect()->route('admin.workflow-categories.index');
    }

    public function edit(WorkflowCategory $workflowCategory)
    {
        abort_if(Gate::denies('workflow_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.workflowCategories.edit', compact('workflowCategory'));
    }

    public function update(UpdateWorkflowCategoryRequest $request, WorkflowCategory $workflowCategory)
    {
        $workflowCategory->update($request->all());

        return redirect()->route('admin.workflow-categories.index');
    }

    public function show(WorkflowCategory $workflowCategory)
    {
        abort_if(Gate::denies('workflow_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowCategory->load('categoryWorkflowServices');

        return view('admin.workflowCategories.show', compact('workflowCategory'));
    }

    public function destroy(WorkflowCategory $workflowCategory)
    {
        abort_if(Gate::denies('workflow_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $workflowCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroyWorkflowCategoryRequest $request)
    {
        $workflowCategories = WorkflowCategory::find(request('ids'));

        foreach ($workflowCategories as $workflowCategory) {
            $workflowCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
