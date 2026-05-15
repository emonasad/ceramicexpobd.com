<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;

class GalleryController extends Controller
{

    use MediaUploadingTrait;

    public function gallery()
    {
        $gallery = Gallery::subcategories()
            ->with(['parent', 'media'])
            ->latest()
            ->get();

        return view('admin.pages.gallery.index', compact('gallery'));
    }


    public function galleryCreate()
    {
        $years = Gallery::years()->orderBy('event_year', 'desc')->get();

        return view('admin.pages.gallery.create', compact('years'));
    }

    public function galleryEdit(Request $request)
    {
        $gallery = Gallery::with(['parent', 'media'])->subcategories()->findOrFail($request->id);
        $years = Gallery::years()->orderBy('event_year', 'desc')->get();

        return view('admin.pages.gallery.edit', compact('gallery', 'years'));
    }

    public function galleryStore(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'event_year' => 'required|digits:4',
        ]);

        $yearGallery = Gallery::findOrCreateYear($validatedData['event_year']);

        $gallery = Gallery::create([
            'title' => $validatedData['title'],
            'slug' => Gallery::generateUniqueSlug($validatedData['title']),
            'event_year' => $validatedData['event_year'],
            'parent_id' => $yearGallery->id,
        ]);

        if ($request->filled('cover_image')) {
            $gallery->addMedia(storage_path('tmp/uploads/' . basename($request->input('cover_image'))))
                ->toMediaCollection('cover_image');
        }

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery subcategory created successfully.');
    }

    public function galleryUpdate(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'event_year' => 'required|digits:4',
        ]);

        $gallery = Gallery::subcategories()->findOrFail($request->id);
        $previousYearGallery = $gallery->parent;
        $yearGallery = Gallery::findOrCreateYear($data['event_year']);

        $gallery->update([
            'title' => $data['title'],
            'slug' => $gallery->title !== $data['title']
                ? Gallery::generateUniqueSlug($data['title'])
                : $gallery->slug,
            'event_year' => $data['event_year'],
            'parent_id' => $yearGallery->id,
        ]);

        if ($request->filled('cover_image')) {
            $gallery->addMedia(storage_path('tmp/uploads/' . basename($request->input('cover_image'))))
                ->toMediaCollection('cover_image');
        }

        if ($previousYearGallery && $previousYearGallery->id !== $yearGallery->id && $previousYearGallery->children()->count() === 0) {
            $previousYearGallery->delete();
        }

        return redirect()->back()->with('success', 'Gallery updated successfully.');
    }

    public function galleryDelete(Request $request)
    {
        $gallery = Gallery::subcategories()->findOrFail($request->id);
        $yearGallery = $gallery->parent;
        $gallery->delete();

        if ($yearGallery && $yearGallery->children()->count() === 0) {
            $yearGallery->delete();
        }

        return redirect()->back()->with('success', 'Gallery deleted successfully.');
    }

    public function galleryImageUpload(Request $request)
    {
        $gallery = Gallery::with(['media', 'parent'])->subcategories()->findOrFail($request->id);
        return view('admin.pages.gallery.uploader', compact('gallery'));
    }

    public function galleryImageStore(Request $request)
    {
        $gallery = Gallery::subcategories()->findOrFail($request->id);

        if ($request->filled('cover_image')) {
            $gallery->addMedia(storage_path('tmp/uploads/' . basename($request->input('cover_image'))))
                ->toMediaCollection('cover_image');
        }

        foreach ($request->input('image', []) as $file) {
            $gallery->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('image');
        }

        return redirect()->back()->with('success', 'Gallery images updated successfully.');
    }

    public function deleteMedia($galleryId, $mediaId)
    {
        $gallery = Gallery::subcategories()->findOrFail($galleryId);
        $mediaItem = $gallery->media()->find($mediaId);

        if (!$mediaItem) {
            return redirect()->back()->with('error', 'Media not found.');
        }

        $mediaItem->delete();

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}
