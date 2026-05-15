<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\VideoGallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\VideoGalleryRequest;

class VideoGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $VideoGallerys = VideoGallery::get();
        return view('admin.pages.video_gallery.index', compact('VideoGallerys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.video_gallery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VideoGalleryRequest $request)
    {
        VideoGallery::create($request->all());
        return redirect()->route('video-gallery.create')->with('success', 'Video created successfully');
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
    public function edit(VideoGallery $VideoGallery)
    {
        return view('admin.pages.video_gallery.edit', compact('VideoGallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VideoGalleryRequest $request, VideoGallery $VideoGallery)
    {
        $VideoGallery->update($request->all());
        return redirect()->back()->with('success', 'video updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VideoGallery $VideoGallery)
    {
        $VideoGallery->delete();
        return back()->with('success', 'video deleted successfully');
    }
}
