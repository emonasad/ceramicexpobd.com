@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            {{ trans('global.show') }} {{ trans('cruds.slider.title') }}
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('exhibitors.index') }}">
                        Back to list
                    </a>
                </div>
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>
                                Id
                            </th>
                            <td>
                                {{ $exhibitor->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.category') }}
                            </th>
                            <td>
                                {{ App\Models\Exhibitor::CATEGORY_SELECT[$exhibitor->category] ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.title') }}
                            </th>
                            <td>
                                {{ $exhibitor->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.sub_title') }}
                            </th>
                            <td>
                                {{ $exhibitor->sub_title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.image') }}
                            </th>
                            <td>
                                @if ($exhibitor->image)
                                    <a href="{{ $exhibitor->image->getUrl() }}" target="_blank"
                                        style="display: inline-block">
                                        <img src="{{ $exhibitor->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.mobile_image') }}
                            </th>
                            <td>
                                @if ($exhibitor->mobile_image)
                                    <a href="{{ $exhibitor->mobile_image->getUrl() }}" target="_blank"
                                        style="display: inline-block">
                                        <img src="{{ $exhibitor->mobile_image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.link') }}
                            </th>
                            <td>
                                {{ $exhibitor->link }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('exhibitors.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
