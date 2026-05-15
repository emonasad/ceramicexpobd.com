<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyChildCategoryRequest;
use App\Http\Requests\StoreChildCategoryRequest;
use App\Http\Requests\UpdateChildCategoryRequest;
use App\Models\ChildCategory;
use App\Models\ProductCategory;
use App\Models\SubCategory;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class ChildCategoryController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('child_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $childCategories = ChildCategory::with(['category', 'sub_category', 'media'])->get();

        return view('admin.childCategories.index', compact('childCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('child_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ProductCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $sub_categories = SubCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.childCategories.create', compact('categories', 'sub_categories'));
    }

    public function store(StoreChildCategoryRequest $request)
    {
        $childCategory = ChildCategory::create($request->all());

        if ($request->input('image', false)) {
            $childCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
        }

        if ($request->input('mobile_image', false)) {
            $childCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
        }

        foreach ($request->input('slider_images', []) as $file) {
            $childCategory->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('slider_images');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $childCategory->id]);
        }

        return redirect()->route('admin.child-categories.index');
    }

    public function edit(ChildCategory $childCategory)
    {
        abort_if(Gate::denies('child_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ProductCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $sub_categories = SubCategory::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $childCategory->load('category', 'sub_category');

        return view('admin.childCategories.edit', compact('categories', 'childCategory', 'sub_categories'));
    }

    public function update(UpdateChildCategoryRequest $request, ChildCategory $childCategory)
    {
        $childCategory->update($request->all());

        if ($request->input('image', false)) {
            if (! $childCategory->image || $request->input('image') !== $childCategory->image->file_name) {
                if ($childCategory->image) {
                    $childCategory->image->delete();
                }
                $childCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        } elseif ($childCategory->image) {
            $childCategory->image->delete();
        }

        if ($request->input('mobile_image', false)) {
            if (! $childCategory->mobile_image || $request->input('mobile_image') !== $childCategory->mobile_image->file_name) {
                if ($childCategory->mobile_image) {
                    $childCategory->mobile_image->delete();
                }
                $childCategory->addMedia(storage_path('tmp/uploads/' . basename($request->input('mobile_image'))))->toMediaCollection('mobile_image');
            }
        } elseif ($childCategory->mobile_image) {
            $childCategory->mobile_image->delete();
        }

        if (count($childCategory->slider_images) > 0) {
            foreach ($childCategory->slider_images as $media) {
                if (! in_array($media->file_name, $request->input('slider_images', []))) {
                    $media->delete();
                }
            }
        }
        $media = $childCategory->slider_images->pluck('file_name')->toArray();
        foreach ($request->input('slider_images', []) as $file) {
            if (count($media) === 0 || ! in_array($file, $media)) {
                $childCategory->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('slider_images');
            }
        }

        return redirect()->route('admin.child-categories.index');
    }

    public function show(ChildCategory $childCategory)
    {
        abort_if(Gate::denies('child_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $childCategory->load('category', 'sub_category', 'childCategoryProducts');

        return view('admin.childCategories.show', compact('childCategory'));
    }

    public function destroy(ChildCategory $childCategory)
    {
        abort_if(Gate::denies('child_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $childCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroyChildCategoryRequest $request)
    {
        $childCategories = ChildCategory::find(request('ids'));

        foreach ($childCategories as $childCategory) {
            $childCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('child_category_create') && Gate::denies('child_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new ChildCategory();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
