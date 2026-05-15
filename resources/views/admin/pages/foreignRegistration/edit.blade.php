@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            Edit Registration
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('registration.update', [$registration->id]) }}"
                enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label class="required" for="name">{{ trans('cruds.contact.fields.name') }}</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name"
                        id="name" value="{{ old('name', $registration->name) }}" required>
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.contact.fields.name_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="interest_area">Interest Area</label>
                    <input class="form-control {{ $errors->has('interest_area') ? 'is-invalid' : '' }}" type="text"
                        name="interest_area" id="interest_area" value="{{ old('interest_area', $registration->interest_area) }}">
                    @if ($errors->has('interest_area'))
                        <div class="invalid-feedback">
                            {{ $errors->first('interest_area') }}
                        </div>
                    @endif
                    <span class="help-block> </span>
                </div>
                <div class="form-group">
                    <label for="email">{{ trans('cruds.contact.fields.email') }}</label>
                    <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email"
                        name="email" id="email" value="{{ old('email', $registration->email) }}" readonly>
                    @if ($errors->has('email'))
                        <div class="invalid-feedback">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.contact.fields.email_helper') }}</span>
                </div>

                <div class="form-group">
                    <label for="profession">Profession</label>
                    <input class="form-control {{ $errors->has('profession') ? 'is-invalid' : '' }}" type="profession"
                        name="profession" id="profession" value="{{ old('profession', $registration->profession) }}">
                    @if ($errors->has('profession'))
                        <div class="invalid-feedback">
                            {{ $errors->first('profession') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="company">Company</label>
                    <input class="form-control {{ $errors->has('company') ? 'is-invalid' : '' }}" type="company"
                        name="company" id="company" value="{{ old('company', $registration->company) }}">
                    @if ($errors->has('company'))
                        <div class="invalid-feedback">
                            {{ $errors->first('company') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="country">Country</label>
                    <select name="country" id="country" class="form-select select2 custom-select">
                        <option value="" selected>Select Country</option>
                        <option value="bangladesh">Bangladesh</option>
                    </select>

                    @if ($errors->has('country'))
                        <div class="invalid-feedback">
                            {{ $errors->first('country') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="division">Division</label>
                    <select name="division" id="division" class="form-select select2 custom-select" disabled>
                        <option value="">Select Division</option>
                    </select>

                    @if ($errors->has('division'))
                        <div class="invalid-feedback">
                            {{ $errors->first('division') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="district">District</label>
                    <select name="district" id="district" class="form-select select2 custom-select" disabled>
                        <option value="">Select District</option>
                    </select>

                    @if ($errors->has('district'))
                        <div class="invalid-feedback">
                            {{ $errors->first('district') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="postcode">Postcode</label>
                    <input class="form-control {{ $errors->has('postcode') ? 'is-invalid' : '' }}" type="postcode"
                        name="postcode" id="postcode" value="{{ old('postcode', $registration->postcode) }}">
                    @if ($errors->has('postcode'))
                        <div class="invalid-feedback">
                            {{ $errors->first('postcode') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" type="address"
                        name="address" id="address" value="{{ old('address', $registration->address) }}">
                    @if ($errors->has('address'))
                        <div class="invalid-feedback">
                            {{ $errors->first('address') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="message">{{ trans('cruds.contact.fields.message') }}</label>
                    <textarea class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}" name="message" id="message"
                        required>{{ old('message', $registration->message) }}</textarea>
                    @if ($errors->has('message'))
                        <div class="invalid-feedback">
                            {{ $errors->first('message') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.contact.fields.message_helper') }}</span>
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

@push('css')
<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow,
    .select2-container--default .select2-selection--single{
        height: 40px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        line-height: 38px;
    }
    .text-danger{
        font-size: 12px;
    }
</style>
@endpush
@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2();

        // Enable Division dropdown when Country is selected
        $('#country').on('change', function() {
            let country = $(this).val();
            $('#division').prop('disabled', true).empty().append('<option value="">Select Division</option>');
            $('#district').prop('disabled', true).empty().append('<option value="">Select District</option>');
            $('#upazila').prop('disabled', true).empty().append('<option value="">Select Upazila</option>');

            if (country === 'bangladesh') {
                loadDivisions();
            }
        });

        // Load Divisions via AJAX
        function loadDivisions() {
            $.ajax({
                url: '{{ asset("geojson/bd-divisions.json") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    let divisions = response.divisions;
                    $.each(divisions, function(index, division) {
                        $('#division').append('<option value="'+division.id+'">'+division.name+'</option>');
                    });
                    $('#division').prop('disabled', false);
                }
            });
        }

        // Load Districts based on selected Division
        $('#division').on('change', function() {
            let divisionId = $(this).val();
            $('#district').prop('disabled', true).empty().append('<option value="">Select District</option>');
            $('#upazila').prop('disabled', true).empty().append('<option value="">Select Upazila</option>');

            if (divisionId) {
                $.ajax({
                    url: '{{ asset("geojson/bd-districts.json") }}',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        let districts = response.districts;
                        $.each(districts, function(index, district) {
                            if (district.division_id == divisionId) {
                                $('#district').append('<option value="'+district.id+'">'+district.name+'</option>');
                            }
                        });
                        $('#district').prop('disabled', false);
                    }
                });
            }
        });

        // Load Upazilas based on selected District
        $('#district').on('change', function() {
            let districtId = $(this).val();
            $('#upazila').prop('disabled', true).empty().append('<option value="">Select Upazila</option>');

            if (districtId) {
                $.ajax({
                    url: '{{ asset("geojson/bd-upazilas.json") }}',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        let upazilas = response.upazilas;
                        $.each(upazilas, function(index, upazila) {
                            if (upazila.district_id == districtId) {
                                $('#upazila').append('<option value="'+upazila.id+'">'+upazila.name+'</option>');
                            }
                        });
                        $('#upazila').prop('disabled', false);
                    }
                });
            }
        });
    });
</script>
@endpush
