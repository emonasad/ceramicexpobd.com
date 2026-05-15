@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Login</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-md-2 col-lg-8 offset-lg-2 mb-5">
                        @if (session('message'))
                            <div class="alert alert-info" role="alert">
                                {{ session('message') }}
                            </div>
                        @endif
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="contact-form-card p-4 bg-white rounded h-100">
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
                                    <input type="password" placeholder="Password" class="form-control" name="password"
                                        required autocomplete="new-password">
                                    @error('password')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="input-group mb-4">
                                    <div class="form-check checkbox">
                                        <input class="form-check-input" name="remember" type="checkbox" id="remember"
                                            style="vertical-align: middle;" />
                                        <label class="form-check-label" for="remember" style="vertical-align: middle;">
                                            {{ trans('global.remember_me') }}
                                        </label>
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-6">
                                        <div class="submit-btn-wrap">
                                            <button type="submit"
                                                class="btn btn-primary rounded-pill px-5 py-3">Login</button>
                                        </div>
                                    </div>
                                    <div class="col-6 text-end">
                                        @if (Route::has('password.request'))
                                            <a class="btn btn-link px-0" href="{{ route('password.request') }}">
                                                {{ trans('global.forgot_password') }}
                                            </a><br>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection
