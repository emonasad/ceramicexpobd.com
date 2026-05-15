@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Speaker
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('accommodation.index') }}">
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
                                {{ $accommodation->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Name
                            </th>
                            <td>
                                {{ $accommodation->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Designation
                            </th>
                            <td>
                                {{ $accommodation->designation }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Link
                            </th>
                            <td>
                                {{ $accommodation->link }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.image') }}
                            </th>
                            <td>
                                @if ($accommodation->image)
                                    <a href="{{ $accommodation->image->getUrl() }}" target="_blank"
                                        style="display: inline-block">
                                        <img src="{{ $accommodation->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('accommodation.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
