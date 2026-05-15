<?php

namespace App\Http\Controllers\Admin\Pages;

use Illuminate\Http\Request;
use App\Models\Accommodation;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreAccommodationRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyAccommodationRequest;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AccommodationController extends Controller
{

    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accommodations = Accommodation::with(['media'])->get();
        return view('admin.pages.accommodation.index', compact('accommodations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.accommodation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccommodationRequest $request)
    {
        $accommodation = Accommodation::create($request->all());

        if ($request->input('image', false)) {
            $accommodation->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $accommodation->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $accommodation->id]);
        }

        return redirect()->route('accommodation.create')->with('success', 'Accommodation created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Accommodation $accommodation)
    {
        return view('admin.pages.accommodation.show', compact('accommodation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accommodation $accommodation)
    {
        return view('admin.pages.accommodation.edit', compact('accommodation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAccommodationRequest $request, Accommodation $accommodation)
    {
        $accommodation->update($request->all());

        if ($request->input('image', false)) {
            if (!$accommodation->image || $request->input('image') !== $accommodation->image->file_name) {
                if ($accommodation->image) {
                    $accommodation->image->delete();
                }
                $accommodation->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($accommodation->image) {
            $accommodation->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$accommodation->mobile_image || $request->input('mobile_image') !== $accommodation->mobile_image->file_name) {
                if ($accommodation->mobile_image) {
                    $accommodation->mobile_image->delete();
                }
                $accommodation->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($accommodation->mobile_image) {
            $accommodation->mobile_image->delete();
        }

        return redirect()->back()->with('success', 'Accommodation updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accommodation $accommodation)
    {
        $accommodation->delete();
        return back()->with('success', 'Accommodation deleted successfully');
    }

    public function massDestroy(MassDestroyAccommodationRequest $request)
    {
        $accommodations = Accommodation::find(request('ids'));

        foreach ($accommodations as $accommodation) {
            $accommodation->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new Accommodation();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
