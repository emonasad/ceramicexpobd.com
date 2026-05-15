<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Sponsor;
use Illuminate\Http\Request;
use App\Models\PartnerAndAssociate;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSponsorRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroySponsorRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PartnersAndAssociatesController extends Controller
{

    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partners = PartnerAndAssociate::with(['media'])->get();
        return view('admin.pages.partner.index', compact('partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.partner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSponsorRequest $request)
    {
        $partners = PartnerAndAssociate::create($request->all());

        if ($request->input('image', false)) {
            $partners->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $partners->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $partners->id]);
        }

        return redirect()->back()->with('success', 'Partners created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(PartnerAndAssociate $partners_and_associate)
    {
        $partners = $partners_and_associate;
        return view('admin.pages.partner.show', compact('partners'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PartnerAndAssociate $partners_and_associate)
    {
        $partners = $partners_and_associate;
        return view('admin.pages.partner.edit', compact('partners'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSponsorRequest $request, PartnerAndAssociate $partners_and_associate)
    {
        $partners = $partners_and_associate;
        $partners->update($request->all());

        if ($request->input('image', false)) {
            if (!$partners->image || $request->input('image') !== $partners->image->file_name) {
                if ($partners->image) {
                    $partners->image->delete();
                }
                $partners->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($partners->image) {
            $partners->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (!$partners->mobile_image || $request->input('mobile_image') !== $partners->mobile_image->file_name) {
                if ($partners->mobile_image) {
                    $partners->mobile_image->delete();
                }
                $partners->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($partners->mobile_image) {
            $partners->mobile_image->delete();
        }

        return redirect()->back()->with('success', 'Partners updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PartnerAndAssociate $partners_and_associate)
    {
        $partners_and_associate->delete();
        return back();
    }

    public function massDestroy(MassDestroySponsorRequest $request)
    {
        $partners = PartnerAndAssociate::find(request('ids'));

        foreach ($partners as $partner) {
            $partner->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new PartnerAndAssociate();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
