@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            Post Event: <strong>{{ $posts->title }}</strong>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('postEvent.postImageStore', $posts->id) }}" enctype="multipart/form-data">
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
                        @foreach ($posts->media as $key => $media)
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
                                        action="{{ route('postEvent.deleteMedia', ['postId' => $posts->id, 'mediaId' => $media->id]) }}"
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
    @parent
    <script>
        // $(function() {
        //     let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

        //     let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
        //     let deleteButton = {
        //         text: deleteButtonTrans,
        //         url: "{{ route('sponsors.massDestroy') }}",
        //         className: 'btn-danger',
        //         action: function(e, dt, node, config) {
        //             var ids = $.map(dt.rows({
        //                 selected: true
        //             }).nodes(), function(entry) {
        //                 return $(entry).data('entry-id')
        //             });

        //             if (ids.length === 0) {
        //                 alert('{{ trans('global.datatables.zero_selected') }}')

        //                 return
        //             }

        //             if (confirm('{{ trans('global.areYouSure') }}')) {
        //                 $.ajax({
        //                         headers: {
        //                             'x-csrf-token': _token
        //                         },
        //                         method: 'POST',
        //                         url: config.url,
        //                         data: {
        //                             ids: ids,
        //                             _method: 'DELETE'
        //                         }
        //                     })
        //                     .done(function() {
        //                         location.reload()
        //                     })
        //             }
        //         }
        //     }
        //     dtButtons.push(deleteButton)


        //     $.extend(true, $.fn.dataTable.defaults, {
        //         orderCellsTop: true,
        //         order: [
        //             [1, 'desc']
        //         ],
        //         pageLength: 100,
        //     });
        //     let table = $('.datatable-Sponsors:not(.ajaxTable)').DataTable({
        //         buttons: dtButtons
        //     })
        //     $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
        //         $($.fn.dataTable.tables(true)).DataTable()
        //             .columns.adjust();
        //     });

        // })
    </script>
@endsection

@section('scripts')
    <script>
        Dropzone.options.imageDropzone = {
            url: '{{ route('postEvent.storeMedia') }}',
            maxFilesize: 5, // MB
            acceptedFiles: '.jpeg,.jpg,.png,.gif',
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
                $('form').find('input[name="image"]').remove()
                $('form').append('<input type="hidden" name="image" value="' + response.name + '">')
            },
            removedfile: function(file) {
                file.previewElement.remove()
                if (file.status !== 'error') {
                    $('form').find('input[name="image"]').remove()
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
