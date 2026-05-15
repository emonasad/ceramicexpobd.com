<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Exhibitor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExhibitorRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyExhibitorRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ExhibitorController extends Controller
{
    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exhibitor = Exhibitor::with(['media'])->get();
        return view('admin.pages.exhibitor.index', compact('exhibitor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.exhibitor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExhibitorRequest $request)
    {
        $exhibitor = Exhibitor::create($request->all());

        if ($request->input('image', false)) {
            $exhibitor->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $exhibitor->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $exhibitor->id]);
        }

        return redirect()->back()->with('success', 'Exhibitor added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exhibitor $exhibitor)
    {
        return view('admin.pages.exhibitor.show', compact('exhibitor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exhibitor $exhibitor)
    {
        return view('admin.pages.exhibitor.edit', compact('exhibitor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreExhibitorRequest $request, Exhibitor $exhibitor)
    {
        $exhibitor->update($request->all());

        if ($request->input('image', false)) {
            if (!$exhibitor->image || $request->input('image') !== $exhibitor->image->file_name) {
                if ($exhibitor->image) {
                    $exhibitor->image->delete();
                }
                $exhibitor->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($exhibitor->image) {
            $exhibitor->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$exhibitor->mobile_image || $request->input('mobile_image') !== $exhibitor->mobile_image->file_name) {
                if ($exhibitor->mobile_image) {
                    $exhibitor->mobile_image->delete();
                }
                $exhibitor->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($exhibitor->mobile_image) {
            $exhibitor->mobile_image->delete();
        }

        return redirect()->back()->with('success', 'Exhibitor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exhibitor $exhibitor)
    {
        $exhibitor->delete();

        return redirect()->route('exhibitors.index')->with('success', 'Exhibitor deleted successfully');
    }

    public function massDestroy(MassDestroyExhibitorRequest $request)
    {
        $exhibitor = Exhibitor::find(request('ids'));

        foreach ($exhibitor as $sponsor) {
            $sponsor->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new Exhibitor();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
