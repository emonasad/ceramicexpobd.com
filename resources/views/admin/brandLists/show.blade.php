@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.brandList.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.brand-lists.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.brandList.fields.id') }}
                        </th>
                        <td>
                            {{ $brandList->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.brandList.fields.title') }}
                        </th>
                        <td>
                            {{ $brandList->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.brandList.fields.description') }}
                        </th>
                        <td>
                            {{ $brandList->description }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.brandList.fields.image') }}
                        </th>
                        <td>
                            @if($brandList->image)
                                <a href="{{ $brandList->image->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $brandList->image->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.brand-lists.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection