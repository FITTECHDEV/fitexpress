<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FIT Exp') }} - Login</title>
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    {{--
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" /> --}}
    @if (strtolower(app('env')) != 'local')
        <script>
            function onSubmit(token) {
                document.getElementById("login-form").submit();
            }
        </script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif


</head>

<body>
    <div id="app">
        <div class="container-scroller">
            <div class="container-fluid page-body-wrapper full-page-wrapper">
                <div class="content-wrapper d-flex align-items-center auth px-0">
                    <div class="row w-100 mx-0">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 mx-auto">
                            {{-- {{dd($IsActiveError)}} --}}
                            @if (isset($IsActiveError))
                                <span class="alert alert-warning">
                                    <strong>{{ __($message) }}</strong>
                                </span>
                            @endif
                            <div class="auth-form-light text-left py-3 px-4 px-sm-5 shadow border rounded">
                                <div class="brand-logo text-center">
                                    <img src="{{ asset('images/logo2.jpg') }}"
                                        class="img-fluid rounded border shadow-lg p-2" alt="logo">
                                    {{-- <h2>{{ config('app.name', 'FIT EXPRESS') }}</h2> --}}
                                </div>
                                {{-- <h4 class="text-center">Hello! let's get started</h4> --}}
                                <h6 class="font-weight-light text-center">Sign in to continue.</h6>
                                <!-- -->
                                <form class="" id="login-form" method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-group">
                                        <input id="LoginID" type="text"
                                            class="form-control form-control-sm border rounded @error('LoginID') is-invalid @enderror"
                                            name="LoginID" value="{{ old('LoginID') }}" required autocomplete="LoginID"
                                            autofocus placeholder="Login ID">
                                        @error('LoginID')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input id="password" type="password"
                                            class="form-control form-control-sm border rounded @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="current-password"
                                            placeholder="Password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="my-2 d-flex  text-center">
                                            <p>
                                                By login in you agree to all the <a href="https://freightintime.com/"
                                                    target="_blank">Terms & Condition</a> of Freight in Time Ltd.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <button data-sitekey="6LfrB6keAAAAAFONabYFG6eUQJkt1qgohd6zc4C7"
                                            data-callback='onSubmit'
                                            class="g-recaptcha btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn p-2"
                                            style="font-size:  18px;">
                                            <i class="ti-user"></i> SIGN IN
                                        </button>

                                    </div>

                                </form>
                                <div class="card">
                                    <div class="card-body login-card-body">
                                        <p class="login-box-msg">{{ __('Sign In Using Single Sign On (SSO)') }}</p>
                                        <img src="https://erp.freightintime.com/site_imgs/microsoft.png" alt="Microsoft Logo"
                                                style="height: 24px; margin-right: 10px;">
                                        <!-- Azure login button -->
                                        <a href="/login/azure" class="btn btn-light">
                                            <span class="fas fa-sign-in-alt"></span> {{ __('Sign In') }}
                                        </a>
                                    </div>
                                </div>



                                <div class="text-center pt-2 font-weight-600" style="font-size: 10px">
                                    {{ config('app.version') }}</div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    <script></script>
</body>

</html>
