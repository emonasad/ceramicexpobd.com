<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Models\EventDirectory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventDirectoryRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EventDirectoryController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        $eventDirectories = EventDirectory::orderBy('event_year', 'desc')->get();
        return view('admin.pages.eventDirectory.index', compact('eventDirectories'));
    }

    public function store(StoreEventDirectoryRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('event_pdf')) {
            $data['event_pdf'] = $request->file('event_pdf')->store('event-directory', 'public');
        }

        $data['category'] = 'event-directory';
        $data['slug'] = EventDirectory::generateUniqueSlug($data['name'] . '-' . $data['event_year']);
        EventDirectory::create($data);

        return redirect()->route('eventDirectory.index')->with('success', 'Event Directory added successfully.');
    }

    public function edit($id)
    {
        $eventDirectory = EventDirectory::findOrFail($id);
        $eventDirectories = EventDirectory::orderBy('event_year', 'desc')->get();

        return view('admin.pages.eventDirectory.index', compact('eventDirectory', 'eventDirectories'));
    }

    public function update(StoreEventDirectoryRequest $request, $id)
    {
        $eventDirectory = EventDirectory::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('event_pdf')) {
            $data['event_pdf'] = $request->file('event_pdf')->store('event-directory', 'public');

            if (!empty($eventDirectory->event_pdf)) {
                Storage::disk('public')->delete($eventDirectory->event_pdf);
            }
        }

        $data['category'] = 'event-directory';
        $data['slug'] = EventDirectory::generateUniqueSlug($data['name'] . '-' . $data['event_year'], $eventDirectory->id);
        $eventDirectory->update($data);

        return redirect()->route('eventDirectory.index')->with('success', 'Event Directory updated successfully.');
    }

    public function destroy($id)
    {
        $eventDirectory = EventDirectory::findOrFail($id);

        if (!empty($eventDirectory->event_pdf)) {
            Storage::disk('public')->delete($eventDirectory->event_pdf);
        }

        $eventDirectory->delete();

        return redirect()->route('eventDirectory.index')->with('success', 'Event Directory deleted successfully.');
    }

    public function imageUpload($id)
    {
        $eventDirectory = EventDirectory::with(['media'])->findOrFail($id);

        return view('admin.pages.eventDirectory.uploader', compact('eventDirectory'));
    }

    public function imageStore(Request $request, $id)
    {
        $eventDirectory = EventDirectory::findOrFail($id);

        foreach ($request->input('image', []) as $file) {
            $eventDirectory->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('image');
        }

        return redirect()->back()->with('success', 'Images uploaded successfully.');
    }

    public function deleteMedia($eventDirectoryId, $mediaId)
    {
        $eventDirectory = EventDirectory::findOrFail($eventDirectoryId);
        $mediaItem = $eventDirectory->media()->find($mediaId);

        if (!$mediaItem) {
            return redirect()->back()->with('error', 'Media not found.');
        }

        $mediaItem->delete();

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }

    public function showPdf($id)
    {
        $eventDirectory = EventDirectory::findOrFail($id);
        $filePath = Storage::disk('public')->path($eventDirectory->event_pdf);

        return response()->file($filePath);
    }
}
