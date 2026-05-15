@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('gallery.create') }}">
                Add Gallery
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Gallery Subcategory List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Event">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                Id
                            </th>
                            <th>
                                Subcategory
                            </th>
                            <th>
                                Year
                            </th>
                            <th>
                                Images
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($gallery as $key => $gallery)
                            <tr data-entry-id="{{ $gallery->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $gallery->id ?? '' }}
                                </td>
                                <td>
                                    {{ $gallery->title ?? '' }}
                                </td>
                                <td>
                                    {{ $gallery->parent->event_year ?? $gallery->event_year }}
                                </td>
                                <td>
                                    {{ $gallery->getMedia('image')->count() }}
                                </td>
                                <td>

                                    <a class="btn btn-xs btn-primary"
                                        href="{{ route('gallery.imageUpload', $gallery->id) }}">
                                        Images
                                    </a>

                                    <a class="btn btn-xs btn-info" href="{{ route('gallery.edit', $gallery->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('gallery.postDelete', ['id' => $gallery->id]) }}" method="POST"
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
