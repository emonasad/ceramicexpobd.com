<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyAwardListRequest;
use App\Http\Requests\StoreAwardListRequest;
use App\Http\Requests\UpdateAwardListRequest;
use App\Models\AwardList;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AwardListController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('award_list_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $awardLists = AwardList::all();

        return view('admin.awardLists.index', compact('awardLists'));
    }

    public function create()
    {
        abort_if(Gate::denies('award_list_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.awardLists.create');
    }

    public function store(StoreAwardListRequest $request)
    {
        $awardList = AwardList::create($request->all());

        return redirect()->route('admin.award-lists.index');
    }

    public function edit(AwardList $awardList)
    {
        abort_if(Gate::denies('award_list_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.awardLists.edit', compact('awardList'));
    }

    public function update(UpdateAwardListRequest $request, AwardList $awardList)
    {
        $awardList->update($request->all());

        return redirect()->route('admin.award-lists.index');
    }

    public function show(AwardList $awardList)
    {
        abort_if(Gate::denies('award_list_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.awardLists.show', compact('awardList'));
    }

    public function destroy(AwardList $awardList)
    {
        abort_if(Gate::denies('award_list_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $awardList->delete();

        return back();
    }

    public function massDestroy(MassDestroyAwardListRequest $request)
    {
        $awardLists = AwardList::find(request('ids'));

        foreach ($awardLists as $awardList) {
            $awardList->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
