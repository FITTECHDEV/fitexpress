<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item {{ \request()->is('/*') ? 'active' : '' }}">
            <a class="nav-link active" href="{{ route('home') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item {{ \request()->is('/calculator') ? 'active' : '' }}">
            <a class="nav-link active" href="{{ route('calculator') }}">
                <i class="mdi mdi-calculator menu-icon"></i>
                <span class="menu-title">Calculator</span>
            </a>
        </li>
        @if (Auth::User()->userProfile->isAdmin())
        {{-- <li
            class="nav-item {{ (\request()->is('/processing') || (Request::get('procesing') == 1)) ? 'active' : '' }}">
            <a class="nav-link active" href="{{ route('processing.index') }}">
                <i class="fa fa-send-o menu-icon"></i>
                <span class="menu-title">Processing</span>
            </a>
        </li> --}}
        <li class="nav-item {{ \request()->is('/scm-dashboard') ? 'active' : '' }}">
            <a class="nav-link active" href="{{ URL::signedRoute('scm_dashboard') }}">
                <i class="mdi mdi-view-dashboard menu-icon"></i>
                <span class="menu-title">SCM Intergration</span>
            </a>
        </li>
        <li class="nav-item {{ \request()->is('/settings') ? 'active' : '' }}">
            <a class="nav-link active" href="{{ route('settings.index') }}">
                <i class="mdi mdi-account-settings menu-icon"></i>
                <span class="menu-title">Settings</span>
            </a>
        </li>
        <li class="nav-item {{ \request()->is('/logs') ? 'active' : '' }}">
            <a class="nav-link active" href="{{ url('/log-viewer') }}" target="_blank">
                <i class="mdi mdi-block-helper menu-icon"></i>
                <span class="menu-title">Logs</span>
            </a>
        </li>
        @endif


        {{-- <li class="nav-item"> --}}
            {{-- <a class="nav-link" href="{{route('shipment.index')}}"> --}}
                {{-- <i class="icon-layout menu-icon"></i> --}}
                {{-- <span class="menu-title">Shipment</span> --}}
                {{-- </a> --}}
            {{-- </li> --}}
        {{-- <li class="nav-item {{ \request()->is('shipment/*') ? 'active' :'' }}">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <i class="icon-layout menu-icon"></i>
                <span class="menu-title">Shipment Info</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="{{route('shipment.create')}}">Create Shipment</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{route('shipment.index')}}">All Shipments</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="{{route('shipment.index')}}?filter=pending">PendingSubmission</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="{{route('shipment.index')}}?filter=submitted">Submitted</a></li>
                </ul>
            </div>
        </li> --}}
    </ul>
</nav>
