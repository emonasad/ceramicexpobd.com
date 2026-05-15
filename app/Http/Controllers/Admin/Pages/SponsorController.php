<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Sponsor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSponsorRequest;
use App\Http\Requests\MassDestroySponsorRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class SponsorController extends Controller
{

    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sponsors = Sponsor::with(['media'])->get();
        return view('admin.pages.sponsors.index', compact('sponsors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.sponsors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSponsorRequest $request)
    {
        $sponsor = Sponsor::create($request->all());

        if ($request->input('image', false)) {
            $sponsor->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $sponsor->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $sponsor->id]);
        }

        return redirect()->route('sponsors.create')->with('success', 'Sponsor created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sponsor $sponsor)
    {
        return view('admin.pages.sponsors.show', compact('sponsor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sponsor $sponsor)
    {
        return view('admin.pages.sponsors.edit', compact('sponsor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSponsorRequest $request, Sponsor $sponsor)
    {
        $sponsor->update($request->all());

        if ($request->input('image', false)) {
            if (!$sponsor->image || $request->input('image') !== $sponsor->image->file_name) {
                if ($sponsor->image) {
                    $sponsor->image->delete();
                }
                $sponsor->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($sponsor->image) {
            $sponsor->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$sponsor->mobile_image || $request->input('mobile_image') !== $sponsor->mobile_image->file_name) {
                if ($sponsor->mobile_image) {
                    $sponsor->mobile_image->delete();
                }
                $sponsor->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($sponsor->mobile_image) {
            $sponsor->mobile_image->delete();
        }

        return redirect()->back()->with('success', 'Sponsor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sponsor $sponsor)
    {
        $sponsor->delete();
        return back()->with('success', 'Sponsor deleted successfully');
    }

    public function massDestroy(MassDestroySponsorRequest $request)
    {
        $sponsors = Sponsor::find(request('ids'));

        foreach ($sponsors as $sponsor) {
            $sponsor->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new Sponsor();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
