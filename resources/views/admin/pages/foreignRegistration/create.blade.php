@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            Create Registration
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="required" for="name">{{ trans('cruds.contact.fields.name') }}</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name"
                        id="name" value="{{ old('name', '') }}" required>
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.contact.fields.name_helper') }}</span>
                </div>

                <div class="form-group">
                    <label class="required" for="email">{{ trans('cruds.contact.fields.email') }}</label>
                    <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email"
                        name="email" id="email" value="{{ old('email') }}">
                    @if ($errors->has('email'))
                        <div class="invalid-feedback">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.contact.fields.email_helper') }}</span>
                </div>

                <div class="form-group">
                    <label class="required" for="country">Country</label>
                    <select name="country" id="country" class="form-select custom-select" required>
                        <option value="">Select Country</option>
                        {{-- Populated by JS --}}
                    </select>
                    @if ($errors->has('country'))
                        <div class="invalid-feedback">{{ $errors->first('country') }}</div>
                    @endif
                </div>

                {{-- Phone (Country Code + Number) --}}
                <div class="form-group">
                    <label class="required" for="phone">Phone Number</label>
                    <div class="d-flex">
                        <select name="country_code" id="country_code" class="form-select me-2" style="max-width: 120px;"
                            required>
                            <option value="">Code</option>
                            {{-- Populated by JS --}}
                        </select>
                        <input class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" type="text"
                            name="phone" id="phone" value="{{ old('phone') }}" placeholder="e.g. 123456789"
                            required>
                    </div>
                    @if ($errors->has('phone'))
                        <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                    @endif
                </div>


                {{-- <div class="form-group">
                    <label class="required" for="profession">Profession</label>
                    <input class="form-control {{ $errors->has('profession') ? 'is-invalid' : '' }}" type="text"
                        name="profession" id="profession" value="{{ old('profession', '') }}" required>
                    @if ($errors->has('profession'))
                        <div class="invalid-feedback">
                            {{ $errors->first('profession') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="company">Company</label>
                    <input class="form-control {{ $errors->has('company') ? 'is-invalid' : '' }}" type="text"
                        name="company" id="company" value="{{ old('company', '') }}" required>
                    @if ($errors->has('company'))
                        <div class="invalid-feedback">
                            {{ $errors->first('company') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="address">Address</label>
                    <input class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" type="text"
                        name="address" id="address" value="{{ old('address', '') }}" required>
                    @if ($errors->has('address'))
                        <div class="invalid-feedback">
                            {{ $errors->first('address') }}
                        </div>
                    @endif
                </div> --}}
                <!-- Profession Dropdown -->
                <div class="form-group">
                    <label class="required" for="profession">Profession</label>
                    <select class="form-control" name="profession" id="profession" required>
                        <option value="">Select Profession</option>
                        <option value="business">Business</option>
                        <option value="service">Service</option>
                        <option value="others">Others</option>
                    </select>
                </div>

                <!-- Company Field -->
                <div class="form-group" id="company-group" style="display: none;">
                    <label class="required" for="company">Company</label>
                    <input class="form-control" type="text" name="company" id="company"
                        value="{{ old('company', '') }}">
                </div>

                <!-- Address Field -->
                <div class="form-group" id="address-group" style="display: none;">
                    <label class="required" for="address">Address</label>
                    <input class="form-control" type="text" name="address" id="address"
                        value="{{ old('address', '') }}">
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
        .select2-container--default .select2-selection--single {
            height: 40px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
        }

        .text-danger {
            font-size: 12px;
        }
    </style>
@endpush
@push('scripts')
    {{-- <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();

            // Enable Division dropdown when Country is selected
            $('#country').on('change', function() {
                let country = $(this).val();
                $('#division').prop('disabled', true).empty().append(
                    '<option value="">Select Division</option>');
                $('#district').prop('disabled', true).empty().append(
                    '<option value="">Select District</option>');
                $('#upazila').prop('disabled', true).empty().append(
                    '<option value="">Select Upazila</option>');

                if (country === 'bangladesh') {
                    loadDivisions();
                }
            });

            // Load Divisions via AJAX
            function loadDivisions() {
                $.ajax({
                    url: '{{ asset('geojson/bd-divisions.json') }}',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        let divisions = response.divisions;
                        $.each(divisions, function(index, division) {
                            $('#division').append('<option value="' + division.id + '">' +
                                division.name + '</option>');
                        });
                        $('#division').prop('disabled', false);
                    }
                });
            }

            // Load Districts based on selected Division
            $('#division').on('change', function() {
                let divisionId = $(this).val();
                $('#district').prop('disabled', true).empty().append(
                    '<option value="">Select District</option>');
                $('#upazila').prop('disabled', true).empty().append(
                    '<option value="">Select Upazila</option>');

                if (divisionId) {
                    $.ajax({
                        url: '{{ asset('geojson/bd-districts.json') }}',
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let districts = response.districts;
                            $.each(districts, function(index, district) {
                                if (district.division_id == divisionId) {
                                    $('#district').append('<option value="' + district
                                        .id + '">' + district.name + '</option>');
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
                $('#upazila').prop('disabled', true).empty().append(
                    '<option value="">Select Upazila</option>');

                if (districtId) {
                    $.ajax({
                        url: '{{ asset('geojson/bd-upazilas.json') }}',
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let upazilas = response.upazilas;
                            $.each(upazilas, function(index, upazila) {
                                if (upazila.district_id == districtId) {
                                    $('#upazila').append('<option value="' + upazila
                                        .id + '">' + upazila.name + '</option>');
                                }
                            });
                            $('#upazila').prop('disabled', false);
                        }
                    });
                }
            });
        });
    </script> --}}

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function () {
            const professionSelect = document.getElementById('profession_type');
            const businessFields = document.getElementById('business_fields');

            function toggleBusinessFields() {
                const value = professionSelect.value;
                if (value === 'business' || value === 'service') {
                    businessFields.style.display = 'block';
                } else {
                    businessFields.style.display = 'none';
                }
            }

            professionSelect.addEventListener('change', toggleBusinessFields);

            // On load
            toggleBusinessFields();
        });
    </script> --}}

    <script>
        $(document).ready(function() {
            function toggleFields() {
                let selected = $('#profession').val();
                if (selected === 'business' || selected === 'service') {
                    $('#company-group').show();
                    $('#address-group').show();
                } else {
                    $('#company-group').hide();
                    $('#address-group').hide();
                }
            }

            // Call initially in case old() repopulates form
            toggleFields();

            // On change event
            $('#profession').on('change', toggleFields);
        });
    </script>


    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country');
            const countryCodeInput = document.getElementById('country_code');
            const oldCountry = "{{ old('country') }}";

            fetch('https://restcountries.com/v2/all?fields=name,callingCodes')
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then(countries => {
                    countries.sort((a, b) => a.name.localeCompare(b.name));
                    countries.forEach(country => {
                        const option = document.createElement('option');
                        option.value = country.name;
                        option.textContent = country.name;
                        option.setAttribute('data-code', country.callingCodes[0] ?
                            `+${country.callingCodes[0]}` : '');

                        if (oldCountry === country.name) {
                            option.selected = true;
                            if (country.callingCodes[0]) {
                                countryCodeInput.value = `+${country.callingCodes[0]}`;
                            }
                        }

                        countrySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error("Failed to load countries:", error);
                });

            // Change event to update country code
            countrySelect.addEventListener('change', function() {
                const selectedOption = countrySelect.options[countrySelect.selectedIndex];
                const code = selectedOption.getAttribute('data-code');
                countryCodeInput.value = code || '';
            });
        });
    </script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country');
            const countryCodeSelect = document.getElementById('country_code');
            const oldCountry = "{{ old('country') }}";
            const oldCountryCode = "{{ old('country_code') }}";

            fetch('https://restcountries.com/v2/all?fields=name,callingCodes')
                .then(response => response.json())
                .then(countries => {
                    countries.sort((a, b) => a.name.localeCompare(b.name));

                    countries.forEach(country => {
                        const name = country.name;
                        const code = country.callingCodes?.[0] ? `+${country.callingCodes[0]}` : '';

                        // Create country option
                        const countryOption = document.createElement('option');
                        countryOption.value = name;
                        countryOption.textContent = name;
                        countryOption.dataset.code = code;
                        if (name === oldCountry) countryOption.selected = true;
                        countrySelect.appendChild(countryOption);

                        // Create country code option
                        if (code) {
                            const codeOption = document.createElement('option');
                            codeOption.value = code;
                            codeOption.textContent = code + ` (${name})`;
                            if (code === oldCountryCode) codeOption.selected = true;
                            countryCodeSelect.appendChild(codeOption);
                        }
                    });

                    // If country is preselected, update code field
                    if (oldCountry && !oldCountryCode) {
                        const selected = [...countrySelect.options].find(opt => opt.value === oldCountry);
                        if (selected && selected.dataset.code) {
                            countryCodeSelect.value = selected.dataset.code;
                        }
                    }
                })
                .catch(error => console.error("Failed to load countries:", error));

            // Update country code when country changes
            countrySelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                const code = selected.dataset.code;

                if (code) {
                    countryCodeSelect.value = code;
                } else {
                    countryCodeSelect.value = '';
                }
            });
        });
    </script>
@endpush
