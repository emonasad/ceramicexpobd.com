@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('messages.create') }}">
                Add Message
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Message List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover datatable datatable-Message">
                    <thead>
                        <tr>
                            <th width="10"></th>
                            <th>Id</th>
                            <th>Title</th>
                            {{-- <th>Role</th> --}}
                            <th>Image</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $key => $message)
                            <tr data-entry-id="{{ $message->id }}">
                                <td></td>
                                <td>{{ $message->id }}</td>
                                <td>{{ $message->title }}</td>
                                {{-- <td>{{ $message->role }}</td> --}}
                                <td>
                                    @if ($message->image)
                                        <a href="{{ asset($message->image->getUrl()) }}" target="_blank"
                                            style="display:inline-block">
                                            <img src="{{ asset($message->image->getUrl('thumb')) }}"
                                                alt="{{ $message->role }}" width="80">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-primary" href="{{ route('messages.show', $message->id) }}">
                                        View
                                    </a>

                                    <a class="btn btn-xs btn-info" href="{{ route('messages.edit', $message->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('messages.destroy', $message->id) }}" method="POST"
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
