<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyServiceePageRequest;
use App\Http\Requests\StoreServiceePageRequest;
use App\Http\Requests\UpdateServiceePageRequest;
use App\Models\ServiceePage;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ServiceePageController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('servicee_page_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceePages = ServiceePage::all();

        return view('admin.serviceePages.index', compact('serviceePages'));
    }

    public function create()
    {
        abort_if(Gate::denies('servicee_page_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.serviceePages.create');
    }

    public function store(StoreServiceePageRequest $request)
    {
        $serviceePage = ServiceePage::create($request->all());

        return redirect()->route('admin.servicee-pages.index');
    }

    public function edit(ServiceePage $serviceePage)
    {
        abort_if(Gate::denies('servicee_page_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.serviceePages.edit', compact('serviceePage'));
    }

    public function update(UpdateServiceePageRequest $request, ServiceePage $serviceePage)
    {
        $serviceePage->update($request->all());

        return redirect()->route('admin.servicee-pages.index');
    }

    public function show(ServiceePage $serviceePage)
    {
        abort_if(Gate::denies('servicee_page_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.serviceePages.show', compact('serviceePage'));
    }

    public function destroy(ServiceePage $serviceePage)
    {
        abort_if(Gate::denies('servicee_page_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceePage->delete();

        return back();
    }

    public function massDestroy(MassDestroyServiceePageRequest $request)
    {
        $serviceePages = ServiceePage::find(request('ids'));

        foreach ($serviceePages as $serviceePage) {
            $serviceePage->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
