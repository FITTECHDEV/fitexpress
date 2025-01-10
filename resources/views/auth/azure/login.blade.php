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
                                {{-- <div class="card">
                                    <div class="card-body login-card-body">
                                        <p class="login-box-msg">{{ __('-or-') }}</p>
                                        <img src="https://erp.freightintime.com/site_imgs/microsoft.png" alt="Microsoft Logo"
                                                style="height: 24px; margin-right: 10px;">
                                        <!-- Azure login button -->
                                        <a href="/login/azure" class="btn btn-light">
                                            <span class="fas fa-sign-in-alt"></span> {{ __('Sign In') }}
                                        </a>
                                    </div>
                                </div> --}}
                                {{-- <div class="card"
                                    style="display: flex; justify-content: center; align-items: center; ">
                                    <div class="card-body login-card-body" style="text-align: center;">
                                        <p class="login-box-msg">{{ __('-or-') }}</p>
                                        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMwAAADACAMAAAB/Pny7AAAAZlBMVEX///8AAACoqKi6urpvb2+IiIgzMzO/v7/p6el0dHTb29vh4eHv7+/l5eXz8/PW1tZ8fHxbW1tHR0crKyv5+fkmJiY+Pj7Hx8dSUlLOzs5oaGixsbGcnJyPj49iYmIKCgoYGBgeHh6/SXzYAAAEr0lEQVR4nO2d6XqqMBBAU22xIgqiAu76/i95tdalkhmzMvN55/y0BjiFZEIyiUoJgiAIgiC4Mc/qdY+Mfj4PqJIOP2g5bMaBXCY9YpUzVT+Iy3xLLfLDIohNb0/tcWG29HfJK2qLK42/DI+H7Ifc1yVbUSvc2frKLEtqhTuVr8wgoVa4s38nmQ+REZkOEBmR6QCR+Y9kquKrC7qRKSa+BzWiG5nhd4hrfYnI4IhMEEQGR2SCIDI4IhMEkcERmSCIDI7IBEFkcEQmCCKDIzJBEBkckQmCyOD8zzLzcW+42xV5gOHoCDJ1O3WmyMBv59fEtGTtrRNBZjRtHXIL5uX1HxKgPkeeZ44go1rzJEcw8Wv953tTz7ydGDKtSrOCnrL06YvT1OvEMWTmxd8DzgbQN1sPZOP1pMWQUVnzeLz9BqoxefvkpU+aaBQZlT3+y3tg7ddl2SVww/eSODJK3dJnj0g10Camzdxb6Fgyp3BTlFWzRWu0Pstu4dxdiCdjAJAyWLm2AqQyO73MR+PYQpPKrDVn/8ExepLKZMewNqQySAa0U1+AVmbSaM5/waUvQCujRnAGVGXfFyCWUekMtFlYR09qGdTGtmdDLqNSONt+Yfmk0cuoHG4FLPsCDGTUEmnTrFpoDjKYjVX0ZCGjcrje2NjwkFE5HG8snjQmMiqFbUrjVoCLDGaTmL6tsZEJ0RfgI6NG8IrIo9m9gWTmow2nLPjEqN5oCp4//t4yWQR7pTRp0zTlznec0VLLXxqDeKMpdrov/FxO0fN1r1NTitV63gfgeRFMJmNWX36ZvXzQNIXgESBi4EFrRKY988UDcJoHk1l0fplmlK9Cp6aM7jMWVC4ycCeJFqc7wzHKnPl0qTP9zi/TjPULF32cOXR+nSYkL7tnmkJKbTq/UBPAeV5cJqPem0jH6vU7jabU6dMxP5upwRuNptj542zDrH9mlB+gKXf5Q9Zjs6/PicpoDF1T0KRYDFL4v1eajWjwkVnCXUJDFz4yS7gT1ZjO03CRQVwM3pd/YSJTw+NaO/M5Gh4ymrTOKyuL+SYWMjU8o2FxX3jIIPfFvL6cYSCzROKLXbYWvQzSjpnGlyvkMgFi5Q1qmZAu1DI5EivtsxtpZTKkTXbICaaV0W1IdMEmVt4glfkGR06cXGhlwL2DreL+HVIZaITeLu7fIZUBqn/pmkEfTSZb7xaHpKixwS69jH18uRJJZnIbRzwuYR1tMpO7SySZ0eNlbsCr082dGr8ja4giM/7z/OzBmdXnhU0fTnH/TgyZ55VN8F7jrcmTldeW8TFk+s8dLnCYePw0buoWK2/EkCmej7gHZ1YGIV1iyKQ26zTrh3uDLE01I4KM3Qra8fU+JuCaQWMiyNgu1J70v4bDbYgfi2AgEw6RwRGZIIgMjsgEQWRwRCYIIoMjMkEQGRyRCYLI4IhMEEQGR2SCIDI4IhMEkcF5d5m3+s2mZPXZBd3I0CEyItMBIiMyHSAyIhOfg68Mp986L31l3upX6BWjPWv8duY+M2LznO28XZRaM1m2nnhuAH+Bx7J1eG91K+Yc9kco6yAuJ7JWOmDHHHpBX9XTQZ+MupsRFEEQBEF4I/4BL+Zd/q7eWl8AAAAASUVORK5CYII="
                                            alt="Microsoft Logo" style="height: 24px; margin-right: 10px;">
                                        <!-- Azure login button -->
                                        <a href="/login/azure" class="btn btn-light">
                                            <span class="fas fa-sign-in-alt"></span> {{ __('SSO') }}
                                        </a>
                                    </div>
                                </div> --}}

                                <div class="mt-3">
                                    <button
                                        class="btn btn-block  btn-primary btn-sm shadow font-weight-medium auth-form-btn p-3"
                                        style="font-size:  18px;">
                                        <a href="/login/azure" class="btn-primary p-2">
                                            <span class="fas fa-sign-in-alt"></span> {{ __('SSO') }}
                                        </a>
                                    </button>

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
