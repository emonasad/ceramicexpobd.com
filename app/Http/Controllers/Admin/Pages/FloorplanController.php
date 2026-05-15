<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Floorplan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreFloorplanRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyFloorplanRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class FloorplanController extends Controller
{

    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $floorplan = Floorplan::with(['media'])->get();
        return view('admin.pages.floorplan.index', compact('floorplan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.floorplan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFloorplanRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('floorplan_pdf')) {
            $file = $request->file('floorplan_pdf');
            $filePath = $file->store('floorplan', 'public');
            $data['floorplan_pdf'] = $filePath;
        }
        $data['slug'] = Floorplan::generateUniqueSlug($data['name']);
        $floorplan = Floorplan::create($data);

        if ($request->input('image', false)) {
            $floorplan->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $floorplan->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $floorplan->id]);
        }

        return redirect()->route('floorplan.index')->with('success', 'Exhibitor added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Floorplan $floorplan)
    {
        return view('admin.pages.floorplan.edit', compact('floorplan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFloorplanRequest $request, Floorplan $floorplan)
    {
        $data = $request->validated();
        if ($request->hasFile('floorplan_pdf')) {
            $file = $request->file('floorplan_pdf');
            $filePath = $file->store('floorplan', 'public');
            $data['floorplan_pdf'] = $filePath;
            if ($floorplan->floorplan_pdf) {
                Storage::disk('public')->delete($floorplan->floorplan_pdf);
            }
        }

        $floorplan->update($data);

        if ($request->input('image', false)) {
            if (!$floorplan->image || $request->input('image') !== $floorplan->image->file_name) {
                if ($floorplan->image) {
                    $floorplan->image->delete();
                }
                $floorplan->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($floorplan->image) {
            $floorplan->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$floorplan->mobile_image || $request->input('mobile_image') !== $floorplan->mobile_image->file_name) {
                if ($floorplan->mobile_image) {
                    $floorplan->mobile_image->delete();
                }
                $floorplan->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($floorplan->mobile_image) {
            $floorplan->mobile_image->delete();
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Floorplan $floorplan)
    {
        $floorplan->delete();
        return redirect()->route('floorplan.index')->with('success', 'Floorplan deleted successfully');
    }

    public function massDestroy(MassDestroyFloorplanRequest $request)
    {
        $exhibitor = Floorplan::find(request('ids'));

        foreach ($exhibitor as $sponsor) {
            $sponsor->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new Floorplan();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }

    public function showPdf($id)
    {
        $floorplan = Floorplan::findOrFail($id);
        $filePath = Storage::disk('public')->path($floorplan->floorplan_pdf);

        return response()->file($filePath);
    }
}
