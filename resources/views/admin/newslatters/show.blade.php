@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.newslatter.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.newslatters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.id') }}
                        </th>
                        <td>
                            {{ $newslatter->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.title') }}
                        </th>
                        <td>
                            {{ $newslatter->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.description') }}
                        </th>
                        <td>
                            {!! $newslatter->description !!}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.images') }}
                        </th>
                        <td>
                            @foreach($newslatter->images as $key => $media)
                                <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $media->getUrl('thumb') }}">
                                </a>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.tag_1') }}
                        </th>
                        <td>
                            {{ $newslatter->tag_1 }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.newslatter.fields.tag_2') }}
                        </th>
                        <td>
                            {{ $newslatter->tag_2 }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.newslatters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection