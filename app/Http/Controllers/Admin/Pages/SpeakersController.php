<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Speaker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpeakerRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroySpeakerRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SpeakersController extends Controller
{

    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $speakers = Speaker::with(['media'])->get();
        return view('admin.pages.speakers.index', compact('speakers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.speakers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSpeakerRequest $request)
    {
        $speakers = Speaker::create($request->all());

        if ($request->input('image', false)) {
            $speakers->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $speakers->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $speakers->id]);
        }

        return redirect()->route('speakers.create')->with('success', 'Speakers created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Speaker $speaker)
    {
        return view('admin.pages.speakers.show', compact('speaker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Speaker $speaker)
    {
        return view('admin.pages.speakers.edit', compact('speaker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSpeakerRequest $request, Speaker $speaker)
    {
        $speaker->update($request->all());

        if ($request->input('image', false)) {
            if (!$speaker->image || $request->input('image') !== $speaker->image->file_name) {
                if ($speaker->image) {
                    $speaker->image->delete();
                }
                $speaker->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($speaker->image) {
            $speaker->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$speaker->mobile_image || $request->input('mobile_image') !== $speaker->mobile_image->file_name) {
                if ($speaker->mobile_image) {
                    $speaker->mobile_image->delete();
                }
                $speaker->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($speaker->mobile_image) {
            $speaker->mobile_image->delete();
        }

        return redirect()->back()->with('success', 'Speaker updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return back()->with('success', 'Speaker deleted successfully');
    }

    public function massDestroy(MassDestroySpeakerRequest $request)
    {
        $sponsors = Speaker::find(request('ids'));

        foreach ($sponsors as $sponsor) {
            $sponsor->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new Speaker();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
