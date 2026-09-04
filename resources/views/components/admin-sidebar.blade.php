<div class="main-nav">
    <div class="logo-box">
        <a href="{{ route('admin.dashboard') }}" class="logo-dark">
            <img src="{{ asset('admin_assets/assets/images/logo-sm.png') }}?v=2" class="logo-sm" alt="{{ config('app.name', 'Royalmade') }}">
            <img src="{{ asset('admin_assets/assets/images/logo-dark.png') }}" class="logo-lg" alt="{{ config('app.name', 'Royalmade') }}">
        </a>
        <a href="{{ route('admin.dashboard') }}" class="logo-light">
            <img src="{{ asset('admin_assets/assets/images/logo-sm.png') }}?v=2" class="logo-sm" alt="{{ config('app.name', 'Royalmade') }}">
            <img src="{{ asset('admin_assets/assets/images/logo-light.png') }}" class="logo-lg" alt="{{ config('app.name', 'Royalmade') }}">
        </a>
    </div>

    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
    </button>

    <div class="scrollbar" data-simplebar>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title">Menu</li>

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-dashboard-2-line"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            @can('View Roles')
            <li class="nav-item">
                <a href="{{ route('admin.roles.index') }}" class="nav-link{{ request()->routeIs('admin.roles.*') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-shield-user-line"></i></span>
                    <span class="nav-text">Roles & Permissions</span>
                </a>
            </li>
            @endcan

            @can('View Users')
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link{{ request()->routeIs('admin.users.*') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-group-line"></i></span>
                    <span class="nav-text">Admin Users</span>
                </a>
            </li>
            @endcan

            @can('View Settings')
            <li class="nav-item">
                <a href="{{ route('admin.settings.index') }}" class="nav-link{{ request()->routeIs('admin.settings.*') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-settings-3-line"></i></span>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
            @endcan

            @can('View Backups')
            <li class="nav-item">
                <a href="javascript:void(0);" id="backup-download-trigger" class="nav-link">
                    <span class="nav-icon"><i class="ri-download-cloud-2-line"></i></span>
                    <span class="nav-text">Backup</span>
                </a>
            </li>
            @endcan

            <li class="menu-title">Account</li>
            <li class="nav-item">
                <a href="{{ route('admin.profile.index') }}" class="nav-link{{ request()->routeIs('admin.profile.*') ? ' active' : '' }}">
                    <span class="nav-icon"><i class="ri-user-line"></i></span>
                    <span class="nav-text">Profile</span>
                </a>
            </li>

            @can('View Action Logs')
                @if(auth()->check() && auth()->user()->hasRole('Admin Developing-Team'))
                    <li class="menu-title">Development</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.action-logs.index') }}" class="nav-link{{ request()->routeIs('admin.action-logs.*') ? ' active' : '' }}">
                            <span class="nav-icon"><i class="ri-history-line"></i></span>
                            <span class="nav-text">Action Logs</span>
                        </a>
                    </li>
                @endif
            @endcan
        </ul>
    </div>
</div>
