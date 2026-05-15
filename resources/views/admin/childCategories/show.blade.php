@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.childCategory.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.child-categories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.id') }}
                        </th>
                        <td>
                            {{ $childCategory->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.category') }}
                        </th>
                        <td>
                            {{ $childCategory->category->title ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.sub_category') }}
                        </th>
                        <td>
                            {{ $childCategory->sub_category->title ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.title') }}
                        </th>
                        <td>
                            {{ $childCategory->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.image') }}
                        </th>
                        <td>
                            @if($childCategory->image)
                                <a href="{{ $childCategory->image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $childCategory->image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.mobile_image') }}
                        </th>
                        <td>
                            @if($childCategory->mobile_image)
                                <a href="{{ $childCategory->mobile_image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $childCategory->mobile_image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.childCategory.fields.slider_images') }}
                        </th>
                        <td>
                            @foreach($childCategory->slider_images as $key => $media)
                                <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $media->getUrl('thumb') }}">
                                </a>
                            @endforeach
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.child-categories.index') }}">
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
            <a class="nav-link" href="#child_category_products" role="tab" data-toggle="tab">
                {{ trans('cruds.product.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="child_category_products">
            @includeIf('admin.childCategories.relationships.childCategoryProducts', ['products' => $childCategory->childCategoryProducts])
        </div>
    </div>
</div>

@endsection