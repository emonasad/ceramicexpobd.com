<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyOfficeAddressRequest;
use App\Http\Requests\StoreOfficeAddressRequest;
use App\Http\Requests\UpdateOfficeAddressRequest;
use App\Models\OfficeAddress;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OfficeAddressController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('office_address_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $officeAddresses = OfficeAddress::all();

        return view('admin.officeAddresses.index', compact('officeAddresses'));
    }

    public function create()
    {
        abort_if(Gate::denies('office_address_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.officeAddresses.create');
    }

    public function store(StoreOfficeAddressRequest $request)
    {
        $officeAddress = OfficeAddress::create($request->all());

        return redirect()->route('admin.office-addresses.index');
    }

    public function edit(OfficeAddress $officeAddress)
    {
        abort_if(Gate::denies('office_address_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.officeAddresses.edit', compact('officeAddress'));
    }

    public function update(UpdateOfficeAddressRequest $request, OfficeAddress $officeAddress)
    {
        $officeAddress->update($request->all());

        return redirect()->route('admin.office-addresses.index');
    }

    public function show(OfficeAddress $officeAddress)
    {
        abort_if(Gate::denies('office_address_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.officeAddresses.show', compact('officeAddress'));
    }

    public function destroy(OfficeAddress $officeAddress)
    {
        abort_if(Gate::denies('office_address_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $officeAddress->delete();

        return back();
    }

    public function massDestroy(MassDestroyOfficeAddressRequest $request)
    {
        $officeAddresses = OfficeAddress::find(request('ids'));

        foreach ($officeAddresses as $officeAddress) {
            $officeAddress->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
