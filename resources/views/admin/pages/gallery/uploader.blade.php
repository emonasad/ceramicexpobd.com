@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            Year: <strong>{{ $gallery->parent->event_year ?? $gallery->event_year }}</strong> |
            Subcategory: <strong>{{ $gallery->title }}</strong>
        </div>

        <div class="card-body border-bottom">
            <form id="cover-image-form" method="POST" action="{{ route('gallery.postImageStore', $gallery->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="form-group mb-0">
                    <label for="cover_image">Subcategory Cover Image</label>
                    <div class="needsclick dropzone {{ $errors->has('cover_image') ? 'is-invalid' : '' }}"
                        id="cover-image-dropzone"></div>
                    @if ($errors->has('cover_image'))
                        <div class="invalid-feedback">
                            {{ $errors->first('cover_image') }}
                        </div>
                    @endif
                    <span class="help-block">এই image টা subcategory listing card-এ show হবে।</span>
                </div>
                <div class="form-group mb-0">
                    <button class="btn btn-primary" type="submit">
                        Save Cover Image
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body">
            <form id="gallery-images-form" method="POST" action="{{ route('gallery.postImageStore', $gallery->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label class="required" for="image">{{ trans('cruds.slider.fields.image') }}</label>
                    <div class="needsclick dropzone {{ $errors->has('image') ? 'is-invalid' : '' }}" id="image-dropzone">
                    </div>
                    @if ($errors->has('image'))
                        <div class="invalid-feedback">
                            {{ $errors->first('image') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.slider.fields.image_helper') }}</span>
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
                <table class=" table table-bordered table-striped table-hover datatable datatable-Sponsors">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                Id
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
                        @php $i = 0 @endphp
                        @foreach ($gallery->getMedia('image') as $key => $media)
                            @php $i++ @endphp
                            <tr data-entry-id="{{ $media->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $i ?? '' }}
                                </td>
                                <td>
                                    @if ($media->getUrl())
                                        <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                            <img width="100" src="{{ $media->getUrl() }}">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <form
                                        action="{{ route('gallery.deleteMedia', ['galleryId' => $gallery->id, 'mediaId' => $media->id]) }}"
                                        method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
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
                $('#cover-image-form').find('input[name="cover_image"]').remove()
                $('#cover-image-form').append('<input type="hidden" name="cover_image" value="' + response.name + '">')
            },
            removedfile: function(file) {
                file.previewElement.remove()
                if (file.status !== 'error') {
                    $('#cover-image-form').find('input[name="cover_image"]').remove()
                    this.options.maxFiles = this.options.maxFiles + 1
                }
            },
            init: function() {
                @if ($gallery->getFirstMedia('cover_image'))
                    var file = {!! json_encode($gallery->getFirstMedia('cover_image')) !!}
                    this.options.addedfile.call(this, file)
                    this.options.thumbnail.call(this, file, file.preview_url || file.original_url)
                    file.previewElement.classList.add('dz-complete')
                    this.options.maxFiles = this.options.maxFiles - 1
                @endif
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
    <script>
        Dropzone.options.imageDropzone = {
            url: '{{ route('gallery.storeMedia') }}',
            maxFilesize: 5, // MB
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
                $('#gallery-images-form').append('<input type="hidden" name="image[]" value="' + response.name + '">')
                file.uploadedFileName = response.name
            },
            removedfile: function(file) {
                file.previewElement.remove()
                if (file.status !== 'error') {
                    if (file.uploadedFileName) {
                        $('#gallery-images-form').find('input[name=\"image[]\"][value=\"' + file.uploadedFileName + '\"]').remove()
                    }
                    this.options.maxFiles = this.options.maxFiles + 1
                }
            },
            init: function() {

            },
            error: function(file, response) {
                if ($.type(response) === 'string') {
                    var message = response //dropzone sends it's own error messages in string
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
