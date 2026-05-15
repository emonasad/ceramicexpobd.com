@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Registration</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-md-2 col-lg-8 offset-lg-2 mb-5">
                        @include('frontend.registration.success-error')
                        <form action="{{ route('front.registrationStore') }}" method="POST">
                            @csrf
                            <div class="contact-form-card p-4 bg-white rounded h-100">

                                <div class="mb-4">
                                    <input type="text" placeholder="Full Name" class="form-control"
                                        name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <input type="Email" placeholder="Email" class="form-control" name="email"
                                        value="{{ old('email') }}" required>
                                    @error('email')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <input type="text" placeholder="Phone" class="form-control" name="phone"
                                        value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <input type="text" placeholder="Profession" class="form-control" name="profession"
                                        value="{{ old('profession') }}" required>
                                    @error('profession')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <input type="text" placeholder="Company Name" class="form-control" name="company"
                                        value="{{ old('company') }}">
                                    @error('company')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <input type="text" placeholder="Address" class="form-control" name="address"
                                        value="{{ old('address') }}" required>
                                    @error('address')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-4">
                                            <select name="country" id="country" class="form-select select2 custom-select">
                                                <option value="" selected>Select Country</option>
                                                <option value="bangladesh">Bangladesh</option>
                                            </select>
                                            @error('country')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="submit-btn-wrap">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3">Send Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

@push('css')
<link href="{{ asset("css/select2.min.css") }}" rel="stylesheet" />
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
<script src="{{ asset("js/select2.min.js") }}"></script>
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

    });
</script>
@endpush
