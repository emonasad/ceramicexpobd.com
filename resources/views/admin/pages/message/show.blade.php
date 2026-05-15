@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Message Details
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('messages.index') }}">
                        Back to list
                    </a>
                </div>
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>Id</th>
                            <td>{{ $message->id }}</td>
                        </tr>
                        <tr>
                            <th>Title</th>
                            <td>{{ $message->title }}</td>
                        </tr>
                        <tr>
                            <th>Content</th>
                            <td>
                                {!! $message->content !!}
                            </td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($message->image)
                                    <a href="{{ asset($message->image->getUrl()) }}" target="_blank"
                                        style="display: inline-block">
                                        <img src="{{ asset($message->image->getUrl('preview')) }}"
                                            alt="{{ $message->title }}" width="120">
                                    </a>
                                @else
                                    <span>No image uploaded</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('messages.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
