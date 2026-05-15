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
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="contact-form-card p-4 bg-white rounded h-100">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="text" placeholder="Full Name" class="form-control"
                                                name="name" value="{{ old('name') }}" required autofocus>
                                            @error('name')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="Email" placeholder="Email" class="form-control" name="email"
                                                value="{{ old('email') }}" required autofocus>
                                            @error('email')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <input type="password" placeholder="Password" class="form-control" name="password"
                                        required autocomplete="new-password">
                                    @error('password')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <input type="password" placeholder="Confirm Password" class="form-control"
                                        name="password_confirmation" required autocomplete="new-password">
                                </div>

                                <div class="submit-btn-wrap">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3">Register</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection
