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
    @if(app('env') != containsStringIgnoringCase('local'))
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
                                <strong>{{__($message)}}</strong>
                            </span>
                            @endif
                            <div class="auth-form-light text-left py-3 px-4 px-sm-5 shadow border rounded">
                                <div class="brand-logo text-center">
                                    <img src="{{asset('images/logo2.jpg')}}" class="img-fluid rounded border shadow-lg p-2" alt="logo">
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
                                            {{-- --}} <p>
                                                By login in you agree to all the <a href="https://freightintime.com/"
                                                    target="_blank">Terms & Condition</a> of Freight in Time Ltd.
                                            </p>{{-- <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember"
                                                    id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                <label class="form-check-label text-muted" for="remember">
                                                    {{ __('Remember Me') }}
                                                </label>
                                            </div> --}}
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <button data-sitekey="6LfrB6keAAAAAFONabYFG6eUQJkt1qgohd6zc4C7"
                                            data-callback='onSubmit'
                                            class="g-recaptcha btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn p-2" style="font-size:  18px;">
                                           <i class="ti-user"></i> SIGN IN
                                        </button>
                                        {{-- <button
                                            class="btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn">SIGN
                                            IN</button> --}}
                                    </div>
                                    {{-- <div class="my-2 d-flex justify-content-center">
                                        <small>{{
                                            \Tremby\LaravelGitVersion\GitVersionHelper::getNameAndVersion()}}</small>
                                        --}}
                                        {{-- <a href="{{ route('password.request') }}"
                                            class="auth-link text-black">Forgot
                                            password?</a>
                                    </div> --}}
                                </form>
                                <div class="text-center pt-2 font-weight-600" style="font-size: 10px">{{ config('app.version') }}</div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            {{-- <div id="cookieNotice" class="light display-right" style="display: none;">
                <div id="closeIcon" style="display: none;">
                </div>
                <div class="title-wrap">
                    <h4>Cookie Consent</h4>
                </div>
                <div class="content-wrap">
                    <div class="msg-wrap">
                        <p>This website uses cookies or similar technologies, to enhance your browsing experience and
                            provide personalized recommendations. By continuing to use our website, you agree to our <a
                                style="color:#115cfa;" href="/privacy-policy">Privacy Policy</a></p>
                        <div class="btn-wrap">
                            <button class="btn-primary" onclick="acceptCookieConsent();">Accept</button>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>

    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        /*let cookie_consent = getCookie("user_cookie_consent");
            if(cookie_consent != ""){
                document.getElementById("cookieNotice").style.display = "none";
            }else{
                document.getElementById("cookieNotice").style.display = "block";
            }

            function setCookie(cname, cvalue, exdays) {
                const d = new Date();
                d.setTime(d.getTime() + (exdays*24*60*60*1000));
                let expires = "expires="+ d.toUTCString();
                document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
            }

            function deleteCookie(cname) {
                const d = new Date();
                d.setTime(d.getTime() + (24*60*60*1000));
                let expires = "expires="+ d.toUTCString();
                document.cookie = cname + "=;" + expires + ";path=/";
            }

            function getCookie(cname) {
                let name = cname + "=";
                let decodedCookie = decodeURIComponent(document.cookie);
                let ca = decodedCookie.split(';');
                for(let i = 0; i <ca.length; i++) {
                    let c = ca[i];
                    while (c.charAt(0) == ' ') {
                        c = c.substring(1);
                    }
                    if (c.indexOf(name) == 0) {
                        return c.substring(name.length, c.length);
                    }
                }
                return "";
            }

            function acceptCookieConsent(){
                deleteCookie('user_cookie_consent');
                setCookie('user_cookie_consent', 1, 30);
                document.getElementById("cookieNotice").style.display = "none";
            }*/
    </script>
</body>

</html>
