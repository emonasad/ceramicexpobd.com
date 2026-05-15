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
                        <form action="{{ route('password.request') }}" method="POST">
                            @csrf
                            <input name="token" value="{{ $token }}" type="hidden">
                            <div class="contact-form-card p-4 bg-white rounded h-100">
                                <div class="mb-4">
                                    <input type="Email" placeholder="{{ trans('global.login_email') }}"
                                        class="form-control" name="email" value="{{ $email ?? old('email') }}" required
                                        autofocus>
                                    @if ($errors->has('email'))
                                        <div class="text-danger">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <input type="password" placeholder="Password" class="form-control" name="password"
                                        required autocomplete="new-password">
                                    @if ($errors->has('password'))
                                        <div class="text-danger">
                                            {{ $errors->first('password') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <input type="password" placeholder="Confirm Password" class="form-control"
                                        name="password_confirmation" required autocomplete="new-password">
                                </div>

                                <div class="submit-btn-wrap">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3">Reset
                                        Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection
