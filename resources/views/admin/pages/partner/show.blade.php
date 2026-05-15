@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            {{ trans('global.show') }} {{ trans('cruds.slider.title') }}
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('partners-and-associates.index') }}">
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
                                {{ $partners->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.category') }}
                            </th>
                            <td>
                                {{ App\Models\PartnerAndAssociate::CATEGORY_SELECT[$partners->category] ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.title') }}
                            </th>
                            <td>
                                {{ $partners->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.sub_title') }}
                            </th>
                            <td>
                                {{ $partners->sub_title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.image') }}
                            </th>
                            <td>
                                @if ($partners->image)
                                    <a href="{{ $partners->image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $partners->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.link') }}
                            </th>
                            <td>
                                {{ $partners->link }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('partners-and-associates.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
