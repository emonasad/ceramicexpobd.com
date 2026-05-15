@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Post Event Create
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('postEvent.postUpdate', $post->id) }}" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="form-group">
                    <label class="required" for="title">Title</label>
                    <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text"
                        name="title" id="title" value="{{ old('title', $post->title ?? '') }}" required>
                    @if ($errors->has('title'))
                        <div class="invalid-feedback">
                            {{ $errors->first('title') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="event_year">Enter Post Event Year</label>
                    <input class="form-control {{ $errors->has('event_year') ? 'is-invalid' : '' }}" type="text"
                        name="event_year" id="event_year" value="{{ old('event_year', $post->event_year ?? date('Y')) }}"
                        required>
                    @if ($errors->has('event_year'))
                        <div class="invalid-feedback">
                            {{ $errors->first('event_year') }}
                        </div>
                    @endif
                </div>

                <!-- PDF Upload field -->
                <div class="form-group">
                    <label for="postevent_pdf">Choose PDF to upload</label>
                    <input class="form-control {{ $errors->has('postevent_pdf') ? 'is-invalid' : '' }}" type="file"
                        name="postevent_pdf" id="postevent_pdf">
                    @if ($errors->has('postevent_pdf'))
                        <div class="invalid-feedback">
                            {{ $errors->first('postevent_pdf') }}
                        </div>
                    @endif
                </div>

                @if (isset($post) && !empty($post->postevent_pdf))
                    <div class="mb-4">
                        <a class="btn btn-xs btn-primary" target="_blank"
                            href="{{ route('postevent.pdf', ['id' => $post->id]) }}?t={{ time() }}"">
                            View Uploaded PDF
                        </a>
                    </div>
                @endif

                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
