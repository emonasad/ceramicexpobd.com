<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Brochure;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreBrochureRequest;

class BrochureController extends Controller
{
    public function index()
    {
        $brochure = Brochure::first();
        return view('admin.pages.brochure.index', compact('brochure'));
    }

    public function store(StoreBrochureRequest $request)
    {
        $data = $request->validated();
        $brochure = Brochure::first();
        if ($brochure) {
            if ($request->hasFile('brochure_pdf')) {
                $file = $request->file('brochure_pdf');
                $filePath = $file->store('brochure', 'public');
                $data['brochure_pdf'] = $filePath;
                if ($brochure->brochure_pdf) {
                    Storage::disk('public')->delete($brochure->brochure_pdf);
                }
            }
            $brochure->update($data);
        } else {
            if ($request->hasFile('brochure_pdf')) {
                $file = $request->file('brochure_pdf');
                $filePath = $file->store('brochure', 'public');
                $data['brochure_pdf'] = $filePath;
            }
            $data['category'] = 'brochure';
            $data['slug'] = Brochure::generateUniqueSlug($data['name']);
            Brochure::create($data);
        }

        return redirect()->route('brochure.index')->with('success', 'Exhibitor added successfully');
    }

    public function showPdf($id)
    {
        $brochure = Brochure::findOrFail($id);
        $filePath = Storage::disk('public')->path($brochure->brochure_pdf);

        return response()->file($filePath);
    }
}
