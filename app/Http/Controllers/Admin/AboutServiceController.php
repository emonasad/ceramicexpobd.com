<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyAboutServiceRequest;
use App\Http\Requests\StoreAboutServiceRequest;
use App\Http\Requests\UpdateAboutServiceRequest;
use App\Models\AboutService;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class AboutServiceController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('about_service_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $aboutServices = AboutService::with(['media'])->get();

        return view('admin.aboutServices.index', compact('aboutServices'));
    }

    public function create()
    {
        abort_if(Gate::denies('about_service_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.aboutServices.create');
    }

    public function store(StoreAboutServiceRequest $request)
    {
        $aboutService = AboutService::create($request->all());

        if ($request->input('image', false)) {
            $aboutService->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $aboutService->id]);
        }

        return redirect()->route('admin.about-services.index');
    }

    public function edit(AboutService $aboutService)
    {
        abort_if(Gate::denies('about_service_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.aboutServices.edit', compact('aboutService'));
    }

    public function update(UpdateAboutServiceRequest $request, AboutService $aboutService)
    {
        $aboutService->update($request->all());

        if ($request->input('image', false)) {
            if (! $aboutService->image || $request->input('image') !== $aboutService->image->file_name) {
                if ($aboutService->image) {
                    $aboutService->image->delete();
                }
                $aboutService->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($aboutService->image) {
            $aboutService->image->delete();
        }

        return redirect()->route('admin.about-services.index');
    }

    public function show(AboutService $aboutService)
    {
        abort_if(Gate::denies('about_service_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.aboutServices.show', compact('aboutService'));
    }

    public function destroy(AboutService $aboutService)
    {
        abort_if(Gate::denies('about_service_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $aboutService->delete();

        return back();
    }

    public function massDestroy(MassDestroyAboutServiceRequest $request)
    {
        $aboutServices = AboutService::find(request('ids'));

        foreach ($aboutServices as $aboutService) {
            $aboutService->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('about_service_create') && Gate::denies('about_service_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new AboutService();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
