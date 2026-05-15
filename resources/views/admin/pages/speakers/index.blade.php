@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('speakers.create') }}">
                Add Speaker
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Speaker List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Speaker">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                Id
                            </th>
                            <th>
                                Name
                            </th>
                            <th>
                                Designation
                            </th>
                            <th>
                                Image
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($speakers as $key => $speaker)
                            <tr data-entry-id="{{ $speaker->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $speaker->id ?? '' }}
                                </td>
                                <td>
                                    {{ $speaker->name ?? '' }}
                                </td>
                                <td>
                                    {{ $speaker->designation ?? '' }}
                                </td>
                                <td>
                                    @if ($speaker->image)
                                        <a href="{{ $speaker->image->getUrl() }}" target="_blank"
                                            style="display: inline-block">
                                            <img src="{{ $speaker->image->getUrl('thumb') }}">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-primary" href="{{ route('speakers.show', $speaker->id) }}">
                                        View
                                    </a>

                                    <a class="btn btn-xs btn-info" href="{{ route('speakers.edit', $speaker->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('speakers.destroy', $speaker->id) }}" method="POST"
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
