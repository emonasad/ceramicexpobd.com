<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\PostEvent;
use App\Models\EventModel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\MassDestroyEventRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Traits\MediaUploadingTrait;

class EventController extends Controller
{

    use MediaUploadingTrait;

    public function index()
    {
        $events = EventModel::get();
        return view('admin.pages.event.index', compact('events'));
    }

    public function create()
    {
        return view('admin.pages.event.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        EventModel::create([
            'title' => $validatedData['title'],
            'slug' => EventModel::generateUniqueSlug($validatedData['title']),
            'description' => $validatedData['description'],
        ]);

        return redirect()->route('event.index')->with('success', 'Event created successfully.');
    }

    public function edit($id)
    {
        $event = EventModel::find($id);
        return view('admin.pages.event.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $event = EventModel::findOrFail($id);
        $event->update([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
        ]);

        return redirect()->route('event.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(EventModel $event)
    {
        $event->delete();
        return redirect()->route('event.index')->with('success', 'Event deleted successfully');
    }

    public function massDestroy(MassDestroyEventRequest $request)
    {
        $event = EventModel::find(request('ids'));

        foreach ($event as $event) {
            $event->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        $model         = new EventModel();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }

    public function posts()
    {
        $posts = PostEvent::get();
        return view('admin.pages.event.posts.index', compact('posts'));
    }


    public function postCreate()
    {
        return view('admin.pages.event.posts.create');
    }

    public function postEdit(Request $request)
    {
        $post = PostEvent::findOrFail($request->id);
        return view('admin.pages.event.posts.edit', compact('post'));
    }

    public function postStore(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'event_year' => 'required|integer',
            'postevent_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('postevent_pdf')) {
            $file = $request->file('postevent_pdf');
            $filePath = $file->store('postevent', 'public');
            $validatedData['postevent_pdf'] = $filePath;
        }

        PostEvent::create([
            'title' => $validatedData['title'],
            'slug' => PostEvent::generateUniqueSlug($validatedData['title']),
            'event_year' => $validatedData['event_year'],
            'postevent_pdf' => $validatedData['postevent_pdf'] ?? NULL,
        ]);

        return redirect()->route('postEvent')
            ->with('success', 'Post Event created successfully.');
    }

    public function showPdf($id)
    {
        $floorplan = PostEvent::findOrFail($id);
        $filePath = Storage::disk('public')->path($floorplan->postevent_pdf);

        return response()->file($filePath);
    }

    public function postUpdate(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'event_year' => 'required|integer',
            'postevent_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $post = PostEvent::findOrFail($request->id);
        if ($request->hasFile('postevent_pdf')) {
            $file = $request->file('postevent_pdf');
            $filePath = $file->store('postevent', 'public');
            $data['postevent_pdf'] = $filePath;
            if ($post->postevent_pdf) {
                Storage::disk('public')->delete($post->postevent_pdf);
            }
        }
        $post->update($data);

        return redirect()->back()->with('success', 'Post event updated successfully.');
    }

    public function postDelete(Request $request)
    {
        $post = PostEvent::findOrFail($request->id);
        $post->delete();
        return redirect()->back()->with('success', 'Post event deleted successfully.');
    }

    public function postImageUpload(Request $request)
    {
        $posts = PostEvent::with(['media'])->where('id', $request->id)->first();
        return view('admin.pages.event.posts.uploader', compact('posts'));
    }

    public function postImageStore(Request $request)
    {
        $post = PostEvent::findOrFail($request->id);

        if ($request->input('image', false)) {
            $post->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        return redirect()->back()->with('success', 'Images uploaded successfully.');
    }

    public function deleteMedia($postId, $mediaId)
    {
        $post = PostEvent::findOrFail($postId);
        $mediaItem = $post->media()->find($mediaId);

        if (!$mediaItem) {
            return redirect()->back()->with('error', 'Media not found.');
        }

        $mediaItem->delete();

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}
