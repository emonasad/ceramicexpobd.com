@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.productCategory.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.product-categories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.id') }}
                        </th>
                        <td>
                            {{ $productCategory->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.title') }}
                        </th>
                        <td>
                            {{ $productCategory->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.sub_title') }}
                        </th>
                        <td>
                            {{ $productCategory->sub_title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.image') }}
                        </th>
                        <td>
                            @if($productCategory->image)
                                <a href="{{ $productCategory->image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $productCategory->image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.mobile_image') }}
                        </th>
                        <td>
                            @if($productCategory->mobile_image)
                                <a href="{{ $productCategory->mobile_image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $productCategory->mobile_image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productCategory.fields.slider_images') }}
                        </th>
                        <td>
                            @foreach($productCategory->slider_images as $key => $media)
                                <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $media->getUrl('thumb') }}">
                                </a>
                            @endforeach
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.product-categories.index') }}">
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
            <a class="nav-link" href="#category_sub_categories" role="tab" data-toggle="tab">
                {{ trans('cruds.subCategory.title') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#category_child_categories" role="tab" data-toggle="tab">
                {{ trans('cruds.childCategory.title') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#category_products" role="tab" data-toggle="tab">
                {{ trans('cruds.product.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="category_sub_categories">
            @includeIf('admin.productCategories.relationships.categorySubCategories', ['subCategories' => $productCategory->categorySubCategories])
        </div>
        <div class="tab-pane" role="tabpanel" id="category_child_categories">
            @includeIf('admin.productCategories.relationships.categoryChildCategories', ['childCategories' => $productCategory->categoryChildCategories])
        </div>
        <div class="tab-pane" role="tabpanel" id="category_products">
            @includeIf('admin.productCategories.relationships.categoryProducts', ['products' => $productCategory->categoryProducts])
        </div>
    </div>
</div>

@endsection