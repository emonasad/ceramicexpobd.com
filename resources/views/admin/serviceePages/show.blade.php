@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.serviceePage.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.servicee-pages.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceePage.fields.id') }}
                        </th>
                        <td>
                            {{ $serviceePage->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceePage.fields.title') }}
                        </th>
                        <td>
                            {{ $serviceePage->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceePage.fields.description') }}
                        </th>
                        <td>
                            {{ $serviceePage->description }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceePage.fields.banner_image') }}
                        </th>
                        <td>
                            {{ $serviceePage->banner_image }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.servicee-pages.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection