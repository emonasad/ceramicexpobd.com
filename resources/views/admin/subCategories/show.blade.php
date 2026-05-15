@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.subCategory.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.sub-categories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.id') }}
                        </th>
                        <td>
                            {{ $subCategory->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.category') }}
                        </th>
                        <td>
                            {{ $subCategory->category->title ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.title') }}
                        </th>
                        <td>
                            {{ $subCategory->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.image') }}
                        </th>
                        <td>
                            @if($subCategory->image)
                                <a href="{{ $subCategory->image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $subCategory->image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.mobile_image') }}
                        </th>
                        <td>
                            @if($subCategory->mobile_image)
                                <a href="{{ $subCategory->mobile_image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $subCategory->mobile_image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.subCategory.fields.slider_images') }}
                        </th>
                        <td>
                            @foreach($subCategory->slider_images as $key => $media)
                                <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $media->getUrl('thumb') }}">
                                </a>
                            @endforeach
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.sub-categories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        {{ trans('global.relatedData') }}
    </div>
    <ul class="nav nav-tabs" role="tablist" id="relationship-tabs">
        <li class="nav-item">
            <a class="nav-link" href="#sub_category_child_categories" role="tab" data-toggle="tab">
                {{ trans('cruds.childCategory.title') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#sub_category_products" role="tab" data-toggle="tab">
                {{ trans('cruds.product.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="sub_category_child_categories">
            @includeIf('admin.subCategories.relationships.subCategoryChildCategories', ['childCategories' => $subCategory->subCategoryChildCategories])
        </div>
        <div class="tab-pane" role="tabpanel" id="sub_category_products">
            @includeIf('admin.subCategories.relationships.subCategoryProducts', ['products' => $subCategory->subCategoryProducts])
        </div>
    </div>
</div>

@endsection