@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Event Directory Images: <strong>{{ $eventDirectory->name }} {{ $eventDirectory->event_year }}</strong>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('eventDirectory.imageStore', $eventDirectory->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label class="required" for="image">Images</label>
                    <div class="needsclick dropzone {{ $errors->has('image') ? 'is-invalid' : '' }}" id="image-dropzone">
                    </div>
                    @if ($errors->has('image'))
                        <div class="invalid-feedback">
                            {{ $errors->first('image') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Image List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Image</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eventDirectory->getMedia('image') as $index => $media)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img width="120" src="{{ $media->getUrl() }}" alt="Event Directory Image">
                                    </a>
                                </td>
                                <td>
                                    <form
                                        action="{{ route('eventDirectory.deleteMedia', ['eventDirectoryId' => $eventDirectory->id, 'mediaId' => $media->id]) }}"
                                        method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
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

@section('scripts')
    <script>
        Dropzone.options.imageDropzone = {
            url: '{{ route('eventDirectory.storeMedia') }}',
            maxFilesize: 5,
            acceptedFiles: '.jpeg,.jpg,.png,.gif',
            maxFiles: 100,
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
                $('form').append('<input type="hidden" name="image[]" value="' + response.name + '">')
            },
            removedfile: function(file) {
                file.previewElement.remove()
            },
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
