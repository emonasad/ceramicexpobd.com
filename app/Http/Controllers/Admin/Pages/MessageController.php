<?php
namespace App\Http\Controllers\Admin\Pages;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use MediaUploadingTrait;
    public function index()
    {
        $messages = Message::all();
        return view('admin.pages.message.index', compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.message.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMessageRequest $request)
    {
        // dd($request->all());
        $message = Message::create($request->all());
        if ($request->input('image', false)) {
            $message->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $message->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $message->id]);
        }
        return redirect()->route('messages.index')->with('success', 'Message created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message)
    {
        return view('admin.pages.message.show', compact('message'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Message $message)
    {
        return view('admin.pages.message.edit', compact('message'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMessageRequest $request, Message $message)
    {
        $message->update($request->all());
        if ($request->input('image', false)) {
            if (! $message->image || $request->input('image') !== $message->image->file_name) {
                if ($message->image) {
                    $message->image->delete();
                }
                $message->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($message->image) {
            $message->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (! $message->mobile_image || $request->input('mobile_image') !== $message->mobile_image->file_name) {
                if ($message->mobile_image) {
                    $message->mobile_image->delete();
                }
                $message->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($message->mobile_image) {
            $message->mobile_image->delete();
        }
        return redirect()->route('messages.index')->with('success', 'Message updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted successfully');
    }
}
