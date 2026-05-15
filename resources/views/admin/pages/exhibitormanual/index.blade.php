@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-success mb-20">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Exhibitor Manual Manage
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('exhibitorManual.store') }}" enctype="multipart/form-data">
                @method('POST')
                @csrf
                <div class="form-group">
                    <label for="name" class="required">Name</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name"
                        id="name" value="{{ old('name', $exhibitorManual->name ?? '') }}">
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </div>

                <!-- PDF Upload field -->
                <div class="form-group">
                    <label for="ex_manual_pdf">Choose PDF to upload</label>
                    <input class="form-control {{ $errors->has('ex_manual_pdf') ? 'is-invalid' : '' }}" type="file"
                        name="ex_manual_pdf" id="ex_manual_pdf">
                    @if ($errors->has('ex_manual_pdf'))
                        <div class="invalid-feedback">
                            {{ $errors->first('ex_manual_pdf') }}
                        </div>
                    @endif
                </div>
                @if (isset($exhibitorManual) && !empty($exhibitorManual->ex_manual_pdf))
                    <div class="mb-4">
                        <a class="btn btn-xs btn-primary" target="_blank"
                            href="{{ route('exhibitorManual.pdf', ['id' => $exhibitorManual->id]) }}?t={{ time() }}"">
                            View Uploaded PDF
                        </a>
                    </div>
                @endif

                <div class="form-group">
                    <label class="required" for="description">Description</label>
                    <textarea class="form-control ckeditor {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description"
                        id="description">{{ old('description', $exhibitorManual->description ?? '') }}</textarea>
                    @if ($errors->has('description'))
                        <div class="invalid-feedback">
                            {{ $errors->first('description') }}
                        </div>
                    @endif
                </div>



                <div class="mt-4"></div>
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
        $(document).ready(function() {
            var allEditors = document.querySelectorAll('.ckeditor');
            for (var i = 0; i < allEditors.length; ++i) {
                ClassicEditor.create(
                    allEditors[i]
                );
            }
        });
    </script>
@endsection
