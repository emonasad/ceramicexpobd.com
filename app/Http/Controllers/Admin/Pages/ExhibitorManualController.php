<?php

namespace App\Http\Controllers\Admin\Pages;

use Illuminate\Http\Request;
use App\Models\ExhibitorManual;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreExhibitorManualRequest;

class ExhibitorManualController extends Controller
{
    public function index()
    {
        $exhibitorManual = ExhibitorManual::first();
        return view('admin.pages.exhibitormanual.index', compact('exhibitorManual'));
    }

    public function store(StoreExhibitorManualRequest $request)
    {
        $data = $request->validated();
        $exhibitorManual = ExhibitorManual::first();
        if ($exhibitorManual) {
            if ($request->hasFile('ex_manual_pdf')) {
                $file = $request->file('ex_manual_pdf');
                $filePath = $file->store('exhibitormanual', 'public');
                $data['ex_manual_pdf'] = $filePath;
                if ($exhibitorManual->ex_manual_pdf) {
                    Storage::disk('public')->delete($exhibitorManual->ex_manual_pdf);
                }
            }
            $exhibitorManual->update($data);
        } else {
            if ($request->hasFile('ex_manual_pdf')) {
                $file = $request->file('ex_manual_pdf');
                $filePath = $file->store('exhibitormanual', 'public');
                $data['ex_manual_pdf'] = $filePath;
            }
            $data['category'] = 'exhibitorManual';
            $data['slug'] = exhibitorManual::generateUniqueSlug($data['name']);
            exhibitorManual::create($data);
        }

        return redirect()->route('exhibitorManual.index')->with('success', 'Exhibito manual added successfully');
    }

    public function showPdf($id)
    {
        $exhibitorManual = exhibitorManual::findOrFail($id);
        $filePath = Storage::disk('public')->path($exhibitorManual->ex_manual_pdf);

        return response()->file($filePath);
    }
}
