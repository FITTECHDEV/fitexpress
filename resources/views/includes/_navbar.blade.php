<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="{{ route('home') }}">
            <img src="{{ asset('images/logo2.jpg') }}" class="mr-2" alt="logo" />
            {{-- {{ config('app.name', 'Fit Express') }} --}}
        </a>
        <a class="navbar-brand brand-logo-mini" href="{{ route('home') }}">
            {{-- <img src="images/logo-mini.svg" alt="logo" /> --}}
            <img src="{{ asset('images/logo2.jpg') }}" class="mr-2" alt="logo" />
            {{-- {{ 'FITEXp' }} --}}
        </a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
            {{-- <li class="nav-item nav-search d-none d-lg-block">
                <div class="input-group">
                    <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                        <span class="input-group-text" id="search">
                            <i class="icon-search"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control"
                        name="searchShipment" id="searchShipment"
                        placeholder="Search Tracking No."
                        aria-label="search" aria-describedby="search">
                </div>
            </li> --}}
            <li class="mr-3">
                <span class="h4">Data Range:
                    <span class="badge badge-secondary">{{ Carbon\Carbon::now()->subMonths(3)->format('d M Y') }}</span>
                    :
                    <span class="badge badge-secondary">{{ Carbon\Carbon::now()->format('d M Y') }}</span>
                </span>
            </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
            {{-- notification --}}
            {{-- <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
                    data-toggle="dropdown">
                    <i class="icon-bell mx-0"></i>
                    <span class="count"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                    aria-labelledby="notificationDropdown">
                    <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-success">
                                <i class="ti-info-alt mx-0"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal">Application Error</h6>
                            <p class="font-weight-light small-text mb-0 text-muted">
                                Just now
                            </p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-warning">
                                <i class="ti-settings mx-0"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal">Settings</h6>
                            <p class="font-weight-light small-text mb-0 text-muted">
                                Private message
                            </p>
                        </div>
                    </a>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-info">
                                <i class="ti-user mx-0"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal">New user registration</h6>
                            <p class="font-weight-light small-text mb-0 text-muted">
                                2 days ago
                            </p>
                        </div>
                    </a>
                </div>
            </li> --}}
            {{-- {{ dd(Session::get('UserOfficeMappings')) }} --}}
            <li class="nav-item nav-profile">
                {{-- <select id="SysCountryCode" name="SysCountryCode" class="form-control border border-primary shadow">
                    @if (Session::get('UserOfficeMappings')->count() > 0)
                        @foreach (Session::get('UserOfficeMappings') as $userOfficeMapping)
                            <option value="{{ $userOfficeMapping->OfficeCode }}"  @if ($userOfficeMapping->OfficeCode == Session::get('SysCountryCode')) selected @endif>
                               {{ $userOfficeMapping->Office }} : {{ $userOfficeMapping->OfficeCode }}
                            </option>
                        @endforeach
                    @else
                    <option value="{{ Session::get('SysCountryCode') }}" selected>{{ Session::get('SysCountryCode') }}</option>
                    @endif
                </select> --}}
                <select id="SysCountryCode" name="SysCountryCode" class="form-control border border-primary shadow">
                    <!-- Default option from session -->
                    <option value="{{ Session::get('SysCountryCode') }}" selected>
                        {{ Session::get('SysCountryCode') }}
                    </option>
                </select>
            </li>
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                    <!-- <img src="{{ asset('images/no_profile_picture.jpg') }}" alt="profile" /> -->
                    <img src="{{ Avatar::create(Auth::user()->full_name ?? 'NA')->toBase64() }}" alt="profile" />
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown shadow" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="/profile">
                        <i class="ti-user text-primary"></i>
                        {{ ucwords(Auth::user()->FirstName . ' ' . Auth::user()->LastName) ?? '' }}
                    </a>
                    {{-- <a class="dropdown-item" href="/profile">
                        <i class="ti-settings text-primary"></i>
                        Settings
                    </a> --}}
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                        <i class="ti-power-off text-primary"></i> {{ __('Logout') }}
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </a>


                </div>
            </li>
            {{-- <li class="nav-item nav-settings d-none d-lg-flex">
                <a class="nav-link" href="#">
                    <i class="icon-ellipsis"></i>
                </a>
            </li> --}}
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>
