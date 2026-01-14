<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        @can('view-fit-express-dashboard')
            <li class="nav-item {{ \request()->is('/*') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ route('home') }}">
                    <i class="icon-grid menu-icon"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
        @endcan


        @can('view-rate-calculator')
            <li class="nav-item {{ \request()->is('/calculator') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ route('calculator') }}">
                    <i class="mdi mdi-calculator menu-icon"></i>
                    <span class="menu-title">Calculator</span>
                </a>
            </li>
        @endcan


        @can('view-scm-Intergration')
            <li class="nav-item {{ \request()->is('/scm-dashboard') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ URL::signedRoute('scm_dashboard') }}">
                    <i class="mdi mdi-view-dashboard menu-icon"></i>
                    <span class="menu-title">Billing</span>
                </a>
            </li>
        @endcan


        @can('view-reports')
            <!-- Replace 'view-reports' with the appropriate permission -->
            <li class="nav-item {{ \request()->is('/reports') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ url('/reports') }}">
                    <i class="mdi mdi-file menu-icon"></i>
                    <span class="menu-title">Reports</span>
                </a>
            </li>
        @endcan

        @can('add-fit-express-user')
            <li class="nav-item {{ \request()->is('/rates') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ url('/rates') }}">
                    <i class="mdi mdi-airplane-check" style="font-size: 18px;"></i>
                    <span class="menu-title">FSC Rates</span>
                </a>
            </li>
        @endcan



        @can('view-rate-calculator')
            <li class="nav-item {{ \request()->is('pickups/dashboard') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ route('pickups.dashboard') }}">
                    <i class="mdi mdi-truck-delivery" style="font-size: 18px;"></i>
                    <span class="menu-title">Pickup Request</span>
                </a>
            </li>
        @endcan




        @can('view-rate-calculator')
            <li class="nav-item {{ \request()->is('tcra*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('tcra.index') }}">
                    <i class="mdi mdi-file-document-outline menu-icon"></i>
                    <span class="menu-title">TCRA</span>
                </a>
            </li>
        @endcan

        {{-- @can('view-rate-calculator')
            <li class="nav-item {{ \request()->is('ar*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('ar.index') }}">
                    <i class="mdi mdi-bank menu-icon"></i>
                    <span class="menu-title">AR</span>
                </a>
            </li>
        @endcan --}}

        @can('add-fit-express-user')
            <li class="nav-item {{ \request()->is('/settings') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ route('settings.index') }}">
                    <i class="mdi mdi-cogs menu-icon"></i>
                    <span class="menu-title">Settings</span>
                </a>
            </li>
        @endcan

        @can('view-system-logs')
            <li class="nav-item {{ \request()->is('/logs') ? 'active' : '' }}">
                <a class="nav-link active" href="{{ url('/log-viewer') }}" target="_blank">
                    <i class="mdi mdi-block-helper menu-icon"></i>
                    <span class="menu-title">Logs</span>
                </a>
            </li>
        @endcan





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
