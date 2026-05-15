@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('accommodation.create') }}">
                Add Accommodation
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Accommodation List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Accommodation">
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
                                Link
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accommodations as $key => $accommodation)
                            <tr data-entry-id="{{ $accommodation->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $accommodation->id ?? '' }}
                                </td>
                                <td>
                                    {{ $accommodation->name ?? '' }}
                                </td>
                                <td>
                                    {{ $accommodation->designation ?? '' }}
                                </td>
                                <td>
                                    @if ($accommodation->image)
                                        <a href="{{ $accommodation->image->getUrl() }}" target="_blank"
                                            style="display: inline-block">
                                            <img src="{{ $accommodation->image->getUrl('thumb') }}">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    {{ $accommodation->link }}
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-primary"
                                        href="{{ route('accommodation.show', $accommodation->id) }}">
                                        View
                                    </a>

                                    <a class="btn btn-xs btn-info"
                                        href="{{ route('accommodation.edit', $accommodation->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('accommodation.destroy', $accommodation->id) }}" method="POST"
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
