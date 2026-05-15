<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroySubCategoryRequest;
use App\Http\Requests\StoreSubCategoryRequest;
use App\Http\Requests\UpdateSubCategoryRequest;
use App\Models\ProductCategory;
use App\Models\SubCategory;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class SubCategoryController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('sub_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subCategories = SubCategory::with(['category', 'media'])->get();

        return view('admin.subCategories.index', compact('subCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('sub_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ProductCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.subCategories.create', compact('categories'));
    }

    public function store(StoreSubCategoryRequest $request)
    {
        $subCategory = SubCategory::create($request->all());

        if ($request->input('image', false)) {
            $subCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $subCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        foreach ($request->input('slider_images', []) as $file) {
            $subCategory->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('slider_images');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $subCategory->id]);
        }

        return redirect()->route('admin.sub-categories.index');
    }

    public function edit(SubCategory $subCategory)
    {
        abort_if(Gate::denies('sub_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ProductCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $subCategory->load('category');

        return view('admin.subCategories.edit', compact('categories', 'subCategory'));
    }

    public function update(UpdateSubCategoryRequest $request, SubCategory $subCategory)
    {
        $subCategory->update($request->all());

        if ($request->input('image', false)) {
            if (! $subCategory->image || $request->input('image') !== $subCategory->image->file_name) {
                if ($subCategory->image) {
                    $subCategory->image->delete();
                }
                $subCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($subCategory->image) {
            $subCategory->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (! $subCategory->mobile_image || $request->input('mobile_image') !== $subCategory->mobile_image->file_name) {
                if ($subCategory->mobile_image) {
                    $subCategory->mobile_image->delete();
                }
                $subCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($subCategory->mobile_image) {
            $subCategory->mobile_image->delete();
        }

        if (count($subCategory->slider_images) > 0) {
            foreach ($subCategory->slider_images as $media) {
                if (! in_array($media->file_name, $request->input('slider_images', []))) {
                    $media->delete();
                }
            }
        }
        $media = $subCategory->slider_images->pluck('file_name')->toArray();
        foreach ($request->input('slider_images', []) as $file) {
            if (count($media) === 0 || ! in_array($file, $media)) {
                $subCategory->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('slider_images');
            }
        }

        return redirect()->route('admin.sub-categories.index');
    }

    public function show(SubCategory $subCategory)
    {
        abort_if(Gate::denies('sub_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subCategory->load('category', 'subCategoryChildCategories', 'subCategoryProducts');

        return view('admin.subCategories.show', compact('subCategory'));
    }

    public function destroy(SubCategory $subCategory)
    {
        abort_if(Gate::denies('sub_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroySubCategoryRequest $request)
    {
        $subCategories = SubCategory::find(request('ids'));

        foreach ($subCategories as $subCategory) {
            $subCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('sub_category_create') && Gate::denies('sub_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new SubCategory();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
