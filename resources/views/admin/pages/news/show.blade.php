@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Show News
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('news.index') }}">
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
                                {{ $news->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.category') }}
                            </th>
                            <td>
                                {{ App\Models\News::CATEGORY_SELECT[$news->category] ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.title') }}
                            </th>
                            <td>
                                {{ $news->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.sub_title') }}
                            </th>
                            <td>
                                {{ $news->sub_title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.image') }}
                            </th>
                            <td>
                                @if ($news->image)
                                    <a href="{{ $news->image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $news->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.slider.fields.link') }}
                            </th>
                            <td>
                                {{ $news->link }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('admin.sliders.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
