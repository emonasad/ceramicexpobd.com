@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            {{ trans('global.create') }} {{ trans('cruds.officeAddress.title_singular') }}
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('admin.office-addresses.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="required" for="office_name">{{ trans('cruds.officeAddress.fields.office_name') }}</label>
                    <input class="form-control {{ $errors->has('office_name') ? 'is-invalid' : '' }}" type="text"
                        name="office_name" id="office_name" value="{{ old('office_name', '') }}" required>
                    @if ($errors->has('office_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('office_name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.officeAddress.fields.office_name_helper') }}</span>
                </div>


                {{-- <div class="form-group">
                    <label class="required" for="address">{{ trans('cruds.officeAddress.fields.address') }}</label>
                    <textarea class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" name="address" id="address" required>{{ old('address') }}</textarea>
                    @if ($errors->has('address'))
                        <div class="invalid-feedback">
                            {{ $errors->first('address') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.officeAddress.fields.address_helper') }}</span>
                </div> --}}

                <div class="form-group">
                    <label class="required" for="address">Address</label>
                    <textarea class="form-control ckeditor {{ $errors->has('address') ? 'is-invalid' : '' }}" name="address" id="address">{{ old('address') }}</textarea>
                    @if ($errors->has('address'))
                        <div class="invalid-feedback">
                            {{ $errors->first('address') }}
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
@endsection

@push('scripts')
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
@endpush
