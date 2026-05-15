@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('seminar-topic.create') }}">
                Add Seminar Topics
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Seminar Topics List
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
                                Name
                            </th>
                            <th>
                                Date
                            </th>
                            <th>
                                Time
                            </th>
                            <th>
                                Status
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($seminarTopics as $key => $seminarTopic)
                            <tr data-entry-id="{{ $seminarTopic->id }}">
                                <td>
                                    {{ $seminarTopic->id ?? '' }}
                                </td>
                                <td>
                                    {{ $seminarTopic->title ?? '' }}
                                </td>
                                <td>
                                    {{ $seminarTopic->date ?? '' }}
                                </td>
                                <td>
                                    {{ $seminarTopic->time ?? '' }}
                                </td>
                                <td>
                                    {{ $seminarTopic->status ?? '' }}
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-info"
                                        href="{{ route('seminar-topic.edit', $seminarTopic->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('seminar-topic.destroy', $seminarTopic->id) }}" method="POST"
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
