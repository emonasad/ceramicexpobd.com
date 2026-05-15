@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('video-gallery.create') }}">
                Add Video
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Video List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Speaker">
                    <thead>
                        <tr>
                            <th>
                                Id
                            </th>
                            <th>
                                Link
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($VideoGallerys as $key => $video)
                            <tr data-entry-id="{{ $video->id }}">
                                <td>
                                    {{ $video->id ?? '' }}
                                </td>
                                <td>
                                    <a href="{{ $video->link ?? '' }}" target="_blank">
                                        {{ $video->link ?? '' }}
                                    </a>
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-info"
                                        href="{{ route('video-gallery.edit', $video->id) }}">
                                        Edit
                                    </a>
                                    <form action="{{ route('video-gallery.destroy', $video->id) }}" method="POST"
                                        onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
                                        style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger" value="Delete">
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
