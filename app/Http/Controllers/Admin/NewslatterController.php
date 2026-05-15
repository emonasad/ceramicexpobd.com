<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyNewslatterRequest;
use App\Http\Requests\StoreNewslatterRequest;
use App\Http\Requests\UpdateNewslatterRequest;
use App\Models\Newslatter;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class NewslatterController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('newslatter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $newslatters = Newslatter::with(['media'])->get();

        return view('admin.newslatters.index', compact('newslatters'));
    }

    public function create()
    {
        abort_if(Gate::denies('newslatter_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.newslatters.create');
    }

    public function store(StoreNewslatterRequest $request)
    {
        $newslatter = Newslatter::create($request->all());

        foreach ($request->input('images', []) as $file) {
            $newslatter->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('images');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $newslatter->id]);
        }

        return redirect()->route('admin.newslatters.index');
    }

    public function edit(Newslatter $newslatter)
    {
        abort_if(Gate::denies('newslatter_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.newslatters.edit', compact('newslatter'));
    }

    public function update(UpdateNewslatterRequest $request, Newslatter $newslatter)
    {
        $newslatter->update($request->all());

        if (count($newslatter->images) > 0) {
            foreach ($newslatter->images as $media) {
                if (! in_array($media->file_name, $request->input('images', []))) {
                    $media->delete();
                }
            }
        }
        $media = $newslatter->images->pluck('file_name')->toArray();
        foreach ($request->input('images', []) as $file) {
            if (count($media) === 0 || ! in_array($file, $media)) {
                $newslatter->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('images');
            }
        }

        return redirect()->route('admin.newslatters.index');
    }

    public function show(Newslatter $newslatter)
    {
        abort_if(Gate::denies('newslatter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.newslatters.show', compact('newslatter'));
    }

    public function destroy(Newslatter $newslatter)
    {
        abort_if(Gate::denies('newslatter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $newslatter->delete();

        return back();
    }

    public function massDestroy(MassDestroyNewslatterRequest $request)
    {
        $newslatters = Newslatter::find(request('ids'));

        foreach ($newslatters as $newslatter) {
            $newslatter->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('newslatter_create') && Gate::denies('newslatter_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new Newslatter();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
