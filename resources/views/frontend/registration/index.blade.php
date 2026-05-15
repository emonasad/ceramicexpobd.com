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
                <div class="row justify-content-center">
                    <div class="col-md-10 mb-5">
                       @include('frontend.registration.success-error')
                        <form action="{{ route('front.registrationStore.seminar') }}" method="POST">
                            @csrf
                            <div class="contact-form-card p-4 bg-white rounded h-100">
 
                                @if($selectedTopic)
                                    <div class="mb-4">
                                        <label for="seminar_topic" class="form-label fw-semibold">Selected Seminar Topic</label>
                                        <input 
                                            type="text" 
                                            id="seminar_topic" 
                                            class="form-control bg-light text-dark fw-bold" 
                                            value="{{ $selectedTopic->title }}" 
                                            readonly
                                        >
                                        <input type="hidden" name="seminar_topic_id" value="{{ $selectedTopic->id }}">
                                    </div>
                                @endif


                                <!-- Full Name -->
                                <div class="mb-4">
                                    <input type="text" placeholder="Full Name" class="form-control" name="name"
                                        value="{{ old('name') }}" required>
                                </div>

                                <!-- Country Dropdown -->
                                <!--<div class="mb-4">-->
                                <!--    <select name="country" id="country" class="form-select" required>-->
                                <!--        <option value="">Select Country</option>-->
                                        <!-- Countries will be populated dynamically -->
                                <!--    </select>-->
                                <!--</div>-->
                                <div class="mb-4 d-flex">
                                    <!--<input type="text" id="country_code" class="form-control me-2" name="country_code"-->
                                    <!--    style="max-width: 100px;" readonly>-->
                                    <input type="text" placeholder="Phone Number" class="form-control" name="phone"
                                        value="{{ old('phone') }}" required>
                                </div>


                                <!-- Email -->
                                <div class="mb-4">
                                    <input type="email" placeholder="Email" class="form-control" name="email"
                                        value="{{ old('email') }}" required>
                                </div>
                                
                                <div class="mb-4">
                                    <input type="text" placeholder="Profession" class="form-control" name="profession"
                                        value="{{ old('profession') }}" required>
                                </div>
                                  <div class="mb-4">
                                    <input type="text" placeholder="Company Name" class="form-control" name="company_name"
                                        value="{{ old('company_name') }}" >
                                </div>
                                    <div class="mb-4">
                                        <input type="text" placeholder="Address" class="form-control" name="address"
                                            value="{{ old('address') }}">
                                    </div>
                                <!-- Submit -->
                                <div class="submit-btn-wrap">
                                    <button type="submit" class="btn btn-danger rounded-pill px-5 py-3">Send Now</button>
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
