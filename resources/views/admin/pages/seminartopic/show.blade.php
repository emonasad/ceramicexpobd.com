@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Speaker
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('speakers.index') }}">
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
                                {{ $speaker->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Name
                            </th>
                            <td>
                                {{ $speaker->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Designation
                            </th>
                            <td>
                                {{ $speaker->designation }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.image') }}
                            </th>
                            <td>
                                @if ($speaker->image)
                                    <a href="{{ $speaker->image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $speaker->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.mobile_image') }}
                            </th>
                            <td>
                                @if ($speaker->mobile_image)
                                    <a href="{{ $speaker->mobile_image->getUrl() }}" target="_blank"
                                        style="display: inline-block">
                                        <img src="{{ $speaker->mobile_image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('speakers.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
