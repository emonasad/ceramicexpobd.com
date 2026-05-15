@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-success mb-20">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Event Directory Manage
        </div>

        <div class="card-body">
            <form method="POST"
                action="{{ isset($eventDirectory) ? route('eventDirectory.update', $eventDirectory->id) : route('eventDirectory.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if (isset($eventDirectory))
                    @method('PUT')
                @else
                    @method('POST')
                @endif

                <div class="form-group">
                    <label for="name" class="required">Name</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text"
                        name="name" id="name" value="{{ old('name', $eventDirectory->name ?? 'Event Directory') }}">
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="event_year" class="required">Year</label>
                    <input class="form-control {{ $errors->has('event_year') ? 'is-invalid' : '' }}" type="number"
                        name="event_year" id="event_year" min="2000" max="2100"
                        value="{{ old('event_year', $eventDirectory->event_year ?? '') }}">
                    @if ($errors->has('event_year'))
                        <div class="invalid-feedback">
                            {{ $errors->first('event_year') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="event_pdf" class="">Choose PDF to upload</label>
                    <input class="form-control {{ $errors->has('event_pdf') ? 'is-invalid' : '' }}" type="file"
                        name="event_pdf" id="event_pdf">
                    @if ($errors->has('event_pdf'))
                        <div class="invalid-feedback">
                            {{ $errors->first('event_pdf') }}
                        </div>
                    @endif
                </div>

                @if (isset($eventDirectory) && !empty($eventDirectory->event_pdf))
                    <div class="mb-4">
                        <a class="btn btn-xs btn-primary" target="_blank"
                            href="{{ route('eventDirectory.pdf', ['id' => $eventDirectory->id]) }}?t={{ time() }}">
                            View Uploaded PDF
                        </a>
                    </div>
                @endif

                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ isset($eventDirectory) ? 'Update' : trans('global.save') }}
                    </button>
                    @if (isset($eventDirectory))
                        <a class="btn btn-secondary" href="{{ route('eventDirectory.index') }}">
                            Cancel
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            Event Directory List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-EventDirectory">
                    <thead>
                        <tr>
                            <th width="10"></th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Year</th>
                            <th>PDF</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eventDirectories as $item)
                            <tr data-entry-id="{{ $item->id }}">
                                <td></td>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->event_year }}</td>
                                <td>
                                    @if (!empty($item->event_pdf))
                                        <a class="btn btn-xs btn-primary" target="_blank"
                                            href="{{ route('eventDirectory.pdf', ['id' => $item->id]) }}?t={{ time() }}">
                                            View PDF
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-primary"
                                        href="{{ route('eventDirectory.imageUpload', $item->id) }}">
                                        Images
                                    </a>

                                    <a class="btn btn-xs btn-info" href="{{ route('eventDirectory.edit', $item->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('eventDirectory.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
                                        style="display: inline-block;">
                                        @method('DELETE')
                                        @csrf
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
