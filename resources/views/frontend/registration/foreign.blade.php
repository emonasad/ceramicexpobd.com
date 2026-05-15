@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Foreign Guest Registration</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 mb-5">
                       @include('frontend.registration.success-error')
                        <form action="{{ route('front.registrationStoreForeign') }}" method="POST">
                            @csrf
                            <div class="contact-form-card p-4 bg-white rounded h-100">
                                <!-- Full Name -->
                                <div class="mb-4">
                                    <input type="text" placeholder="Full Name" class="form-control" name="name"
                                        value="{{ old('name') }}" required>
                                </div>
                                <div class="mb-4">
                                    <input type="text" placeholder="Company Name" class="form-control" name="company_name"
                                        value="{{ old('company_name') }}" >
                                </div>
                                <div class="mb-4 d-flex">
                                    <input type="text" placeholder="Phone Number" class="form-control" name="phone"
                                        value="{{ old('phone') }}" required>
                                </div>
                                <!-- Email -->
                                <div class="mb-4">
                                    <input type="email" placeholder="Email" class="form-control" name="email"
                                        value="{{ old('email') }}" required>
                                </div>
                                  
                                    <div class="mb-4">
                                        <input type="text" placeholder="Country" class="form-control" name="country"
                                            value="{{ old('country') }}">
                                    </div>
                                <!-- Submit -->
                                <div class="submit-btn-wrap">
                                   <button type="submit" class="btn btn-danger rounded-pill px-5 py-3" disabled> Send Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection


@push('scripts')

    <script>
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
    </script>
@endpush