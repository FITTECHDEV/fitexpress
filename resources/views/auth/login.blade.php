<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fit Express - Login</title>
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
    <script>
        function onSubmit(token) {
          document.getElementById("login-form").submit();
        }
    </script>
</head>

<body>
<div id="app">
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="brand-logo text-center">
                                {{-- <img src="{{asset('images/ups/LOGO_S.gif')}}" alt="logo"> --}}
                                <h2>{{ config('app.name', "FIT EXPRESS")}}</h2>
                            </div>
                            {{-- <h4 class="text-center">Hello! let's get started</h4> --}}
                            <h6 class="font-weight-light text-center">Sign in to continue.</h6>
                            <!-- id="login-form" -->
                            <form class="" method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-group">
                                    <input id="LoginID" type="text"
                                           class="form-control form-control-sm @error('LoginID') is-invalid @enderror"
                                           name="LoginID" value="{{ old('LoginID') }}" required
                                            autocomplete="LoginID" autofocus placeholder="Login ID">
                                        @error('LoginID')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input id="password" type="password"
                                            class="form-control form-control-sm @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="current-password" placeholder="Password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    {{-- <div class="form-group">
                                        <div class="my-2 d-flex justify-content-center">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember"
                                                    id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                <label class="form-check-label text-muted" for="remember">
                                                    {{ __('Remember Me') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div> --}}

                                    <div class="mt-3">
                                        <!-- <button data-sitekey="6LfrB6keAAAAAFONabYFG6eUQJkt1qgohd6zc4C7" data-callback='onSubmit' class="g-recaptcha btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn">SIGN IN</button> -->
                                        <button class="btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn">SIGN IN</button>
                                    </div>
                                     <div class="my-2 d-flex justify-content-center">
{{--                                    <small>{{ \Tremby\LaravelGitVersion\GitVersionHelper::getNameAndVersion()}}</small>--}}
                                       {{-- <a href="{{ route('password.request') }}" class="auth-link text-black">Forgot
                                            password?</a>--}}
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
