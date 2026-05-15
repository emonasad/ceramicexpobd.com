<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\ForeignRegistration;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\MassDestroyRegistrationRequest;
use Symfony\Component\HttpFoundation\Response;

class ForeignRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registration = ForeignRegistration::all();
        // dd($registration);
        return view('admin.pages.foreignRegistration.index', compact('registration'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.foreignRegistration.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRegistrationRequest $request)
    {

        $divisions = public_path('geojson/bd-divisions.json');
        if (file_exists($divisions)) {
            $json = file_get_contents($divisions);
            $data = $this->findById($request['division'], json_decode($json, true)['divisions'], 'id');
            $request['division'] = $data['name'];
        }

        $districts = public_path('geojson/bd-districts.json');
        if (file_exists($districts)) {
            $json = file_get_contents($districts);
            $data = $this->findById($request['district'], json_decode($json, true)['districts'], 'id');
            $request['district'] = $data['name'];
        }

        Registration::create($request->all());
        return redirect()->back()->with('message', 'Your registration has been completed.');
    }

    public function findById($id, $data, $type)
    {
        foreach ($data as $item) {
            if ($item[$type] === $id) {
                return $item;
            }
        }
        return null;
    }

    /**
     * Display the specified resource.
     */
    public function show(ForeignRegistration $registration, $id)
    {
        // dd($id);
        $registration = ForeignRegistration::findOrFail($id);
        return view('admin.pages.foreignRegistration.show', compact('registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SeminarRegistration $registration)
    {
        return view('admin.pages.seminarRegistration.edit', compact('registration'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SeminarRegistration $registration)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
            'address' => 'required|string|max:255',
            'profession' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'division' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'postcode' => 'nullable|string|max:255',
        ]);

        $divisions = public_path('geojson/bd-divisions.json');
        if (file_exists($divisions)) {
            $json = file_get_contents($divisions);
            $data = $this->findById($validate['division'], json_decode($json, true)['divisions'], 'id');
            $validate['division'] = $data['name'];
        }

        $districts = public_path('geojson/bd-districts.json');
        if (file_exists($districts)) {
            $json = file_get_contents($districts);
            $data = $this->findById($validate['district'], json_decode($json, true)['districts'], 'id');
            $validate['district'] = $data['name'];
        }

        $registration->update($validate);

        return redirect()->back()->with('success', 'Registration updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // ID দিয়ে রেকর্ড খোঁজা
        $registration = ForeignRegistration::findOrFail($id);
    
        // ডিলিট করা
        $registration->delete();
    
        // সফল মেসেজ সহ ফিরে যাওয়া
        return back()->with('success', 'Registration deleted successfully');
    }


    public function massDestroy(Request $request)
    {
        $sponsors = ForeignRegistration::find(request('ids'));

        foreach ($sponsors as $sponsor) {
            $sponsor->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
