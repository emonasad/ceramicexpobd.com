@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-success mb-20">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Home Manage
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('brochure.store') }}" enctype="multipart/form-data">
                @method('POST')
                @csrf
                <div class="form-group">
                    <label for="name" class="required">Name</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name"
                        id="name" value="{{ old('name', $brochure->name ?? '') }}">
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </div>

                <!-- PDF Upload field -->
                <div class="form-group">
                    <label for="brochure_pdf">Choose PDF to upload</label>
                    <input class="form-control {{ $errors->has('brochure_pdf') ? 'is-invalid' : '' }}" type="file"
                        name="brochure_pdf" id="brochure_pdf">
                    @if ($errors->has('brochure_pdf'))
                        <div class="invalid-feedback">
                            {{ $errors->first('brochure_pdf') }}
                        </div>
                    @endif
                </div>

                @if (isset($brochure) && !empty($brochure->brochure_pdf))
                    <div class="mb-4">
                        <a class="btn btn-xs btn-primary" target="_blank"
                            href="{{ route('brochure.pdf', ['id' => $brochure->id]) }}?t={{ time() }}"">
                            View Uploaded PDF
                        </a>
                    </div>
                @endif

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
