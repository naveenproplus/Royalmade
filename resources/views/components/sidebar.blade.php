<div class="main-nav">
    <div class="logo-box">
        <a href="{{ route('dashboard') }}" class="logo-dark">
            <img src="{{ asset('admin_assets/assets/images/logo-sm.png') }}?v=2" class="logo-sm" alt="{{ config('app.name', 'Royalmade') }}">
            <img src="{{ asset('admin_assets/assets/images/logo-dark.png') }}" class="logo-lg" alt="{{ config('app.name', 'Royalmade') }}">
        </a>
        <a href="{{ route('dashboard') }}" class="logo-light">
            <img src="{{ asset('admin_assets/assets/images/logo-sm.png') }}?v=2" class="logo-sm" alt="{{ config('app.name', 'Royalmade') }}">
            <img src="{{ asset('admin_assets/assets/images/logo-light.png') }}" class="logo-lg" alt="{{ config('app.name', 'Royalmade') }}">
        </a>
    </div>

    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
    </button>

    @php
        $mastersOpen = request()->routeIs('clients.*', 'sites.*', 'projects.*', 'supervisors.*');
        $operationsOpen = request()->routeIs('attendance.*');
        $adminOpen = request()->routeIs('roles.*', 'users.*', 'settings.*');
        $accountOpen = request()->routeIs('profile.*');
        $devOpen = request()->routeIs('action-logs.*');
    @endphp

    <div class="scrollbar" data-simplebar>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title">Menu</li>

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-dashboard-2-line"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            @canany(['View Clients', 'View Sites', 'View Projects', 'View Supervisors'])
            <li class="nav-item">
                <a class="nav-link menu-arrow{{ $mastersOpen ? ' active' : '' }}" href="#sidebarMasters" data-bs-toggle="collapse" role="button" aria-expanded="{{ $mastersOpen ? 'true' : 'false' }}" aria-controls="sidebarMasters">
                    <span class="nav-icon"><i class="ri-database-2-line"></i></span>
                    <span class="nav-text">Masters</span>
                </a>
                <div class="collapse{{ $mastersOpen ? ' show' : '' }}" id="sidebarMasters">
                    <ul class="nav sub-navbar-nav">
                        @can('View Clients')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('clients.*') ? ' active' : '' }}" href="{{ route('clients.index') }}">Clients</a>
                        </li>
                        @endcan
                        @can('View Sites')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('sites.*') ? ' active' : '' }}" href="{{ route('sites.index') }}">Sites</a>
                        </li>
                        @endcan
                        @can('View Projects')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('projects.*') ? ' active' : '' }}" href="{{ route('projects.index') }}">Projects</a>
                        </li>
                        @endcan
                        @can('View Supervisors')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('supervisors.*') ? ' active' : '' }}" href="{{ route('supervisors.index') }}">Supervisors</a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            @can('View Attendance')
            <li class="nav-item">
                <a class="nav-link menu-arrow{{ $operationsOpen ? ' active' : '' }}" href="#sidebarOperations" data-bs-toggle="collapse" role="button" aria-expanded="{{ $operationsOpen ? 'true' : 'false' }}" aria-controls="sidebarOperations">
                    <span class="nav-icon"><i class="ri-hammer-line"></i></span>
                    <span class="nav-text">Operations</span>
                </a>
                <div class="collapse{{ $operationsOpen ? ' show' : '' }}" id="sidebarOperations">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('attendance.*') ? ' active' : '' }}" href="{{ route('attendance.index') }}">Attendance</a>
                        </li>
                    </ul>
                </div>
            </li>
            @endcan

            @canany(['View Roles', 'View Users', 'View Settings', 'View Backups'])
            <li class="nav-item">
                <a class="nav-link menu-arrow{{ $adminOpen ? ' active' : '' }}" href="#sidebarAdministration" data-bs-toggle="collapse" role="button" aria-expanded="{{ $adminOpen ? 'true' : 'false' }}" aria-controls="sidebarAdministration">
                    <span class="nav-icon"><i class="ri-settings-3-line"></i></span>
                    <span class="nav-text">Administration</span>
                </a>
                <div class="collapse{{ $adminOpen ? ' show' : '' }}" id="sidebarAdministration">
                    <ul class="nav sub-navbar-nav">
                        @can('View Roles')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('roles.*') ? ' active' : '' }}" href="{{ route('roles.index') }}">Roles & Permissions</a>
                        </li>
                        @endcan
                        @can('View Users')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('users.*') ? ' active' : '' }}" href="{{ route('users.index') }}">Users</a>
                        </li>
                        @endcan
                        @can('View Settings')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('settings.*') ? ' active' : '' }}" href="{{ route('settings.index') }}">Settings</a>
                        </li>
                        @endcan
                        @can('View Backups')
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="javascript:void(0);" id="backup-download-trigger">Backup</a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            <li class="menu-title">Account</li>
            <li class="nav-item">
                <a class="nav-link menu-arrow{{ $accountOpen ? ' active' : '' }}" href="#sidebarAccount" data-bs-toggle="collapse" role="button" aria-expanded="{{ $accountOpen ? 'true' : 'false' }}" aria-controls="sidebarAccount">
                    <span class="nav-icon"><i class="ri-user-line"></i></span>
                    <span class="nav-text">Account</span>
                </a>
                <div class="collapse{{ $accountOpen ? ' show' : '' }}" id="sidebarAccount">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link{{ request()->routeIs('profile.*') ? ' active' : '' }}" href="{{ route('profile.index') }}">Profile</a>
                        </li>
                    </ul>
                </div>
            </li>

            @can('View Action Logs')
                @if(auth()->check() && auth()->user()->hasRole('Admin Developing-Team'))
                    <li class="menu-title">Development</li>
                    <li class="nav-item">
                        <a class="nav-link menu-arrow{{ $devOpen ? ' active' : '' }}" href="#sidebarDevelopment" data-bs-toggle="collapse" role="button" aria-expanded="{{ $devOpen ? 'true' : 'false' }}" aria-controls="sidebarDevelopment">
                            <span class="nav-icon"><i class="ri-code-s-slash-line"></i></span>
                            <span class="nav-text">Development</span>
                        </a>
                        <div class="collapse{{ $devOpen ? ' show' : '' }}" id="sidebarDevelopment">
                            <ul class="nav sub-navbar-nav">
                                <li class="sub-nav-item">
                                    <a class="sub-nav-link{{ request()->routeIs('action-logs.*') ? ' active' : '' }}" href="{{ route('action-logs.index') }}">Action Logs</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif
            @endcan
        </ul>
    </div>
</div>
