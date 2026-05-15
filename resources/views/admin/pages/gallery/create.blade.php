@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Gallery Create
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('gallery.postStore') }}" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="form-group">
                    <label class="required" for="title">Subcategory Title</label>
                    <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title"
                        id="title" value="{{ old('title') }}" placeholder="Day 1 / Opening Ceremony / Seminar Session"
                        required>
                    @if ($errors->has('title'))
                        <div class="invalid-feedback">
                            {{ $errors->first('title') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="event_year">Event Year</label>
                    <input class="form-control {{ $errors->has('event_year') ? 'is-invalid' : '' }}" type="number"
                        min="2000" max="2099" step="1" name="event_year" id="event_year"
                        value="{{ old('event_year', date('Y')) }}" list="gallery-years" required>
                    <datalist id="gallery-years">
                        @foreach ($years as $year)
                            <option value="{{ $year->event_year }}"></option>
                        @endforeach
                    </datalist>
                    @if ($errors->has('event_year'))
                        <div class="invalid-feedback">
                            {{ $errors->first('event_year') }}
                        </div>
                    @endif
                    <small class="form-text text-muted">এই year না থাকলে save করার সময় নতুন year automatically তৈরি হবে।</small>
                </div>

                <div class="form-group">
                    <label for="cover_image">Subcategory Cover Image</label>
                    <div class="needsclick dropzone {{ $errors->has('cover_image') ? 'is-invalid' : '' }}"
                        id="cover-image-dropzone"></div>
                    @if ($errors->has('cover_image'))
                        <div class="invalid-feedback">
                            {{ $errors->first('cover_image') }}
                        </div>
                    @endif
                    <small class="form-text text-muted">এই image টা frontend subcategory card-এ show হবে।</small>
                </div>

                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        Dropzone.options.coverImageDropzone = {
            url: '{{ route('gallery.storeMedia') }}',
            maxFilesize: 5,
            acceptedFiles: '.jpeg,.jpg,.png,.gif,.webp',
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            params: {
                size: 5,
                width: 4096,
                height: 4096
            },
            success: function(file, response) {
                $('form').find('input[name="cover_image"]').remove()
                $('form').append('<input type="hidden" name="cover_image" value="' + response.name + '">')
            },
            removedfile: function(file) {
                file.previewElement.remove()
                if (file.status !== 'error') {
                    $('form').find('input[name="cover_image"]').remove()
                    this.options.maxFiles = this.options.maxFiles + 1
                }
            },
            init: function() {},
            error: function(file, response) {
                if ($.type(response) === 'string') {
                    var message = response
                } else {
                    var message = response.errors.file
                }
                file.previewElement.classList.add('dz-error')
                _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]')
                _results = []
                for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                    node = _ref[_i]
                    _results.push(node.textContent = message)
                }

                return _results
            }
        }
    </script>
@endsection
