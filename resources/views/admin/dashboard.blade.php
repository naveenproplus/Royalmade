@extends('admin.layout')
@section('title', 'Dashboard')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Dashboard" />
@endsection

@section('content')
@php
    $stats = [
        'total_users' => \App\Models\User::count(),
        'admin_users' => \App\Models\User::where('user_type', 'admin')->count(),
        'roles' => \App\Models\Admin\Role::count(),
        'action_logs' => \App\Models\ActionLog::count(),
    ];
@endphp
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:users-group-two-rounded-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Total Users</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">{{ $stats['total_users'] }}</h3>
                    </div>
                    <div class="col-6">
                        <div id="total_customers" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-6">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:shield-user-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Admin Users</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">{{ $stats['admin_users'] }}</h3>
                    </div>
                    <div class="col-6 text-end">
                        <div id="invoiced_customers" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-5">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:key-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Roles</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">{{ $stats['roles'] }}</h3>
                    </div>
                    <div class="col-6 text-end">
                        <div id="new_sale" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center justify-content-between">
                    <div class="col-5">
                        <div class="avatar-md bg-light bg-opacity-50 rounded">
                            <iconify-icon icon="solar:clipboard-list-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                        <p class="text-muted mb-2 mt-3">Action Logs</p>
                        <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">{{ $stats['action_logs'] }}</h3>
                    </div>
                    <div class="col-6 text-end">
                        <div id="invoiced_sales" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function () {
        if (typeof ApexCharts === 'undefined') return;

        var sparkOptions = {
            chart: { height: 95, parentHeightOffset: 0, type: 'bar', toolbar: { show: false } },
            plotOptions: {
                bar: {
                    barHeight: '100%',
                    columnWidth: '40%',
                    startingShape: 'rounded',
                    endingShape: 'rounded',
                    borderRadius: 4,
                    distributed: true
                }
            },
            grid: { show: false, padding: { top: -20, bottom: -10, left: 0, right: 0 } },
            colors: ['#eef2f7', '#eef2f7', '#094483', '#eef2f7'],
            dataLabels: { enabled: false },
            legend: { show: false },
            xaxis: { categories: ['S', 'M', 'T', 'W', 'T', 'F', 'S'], axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { show: false } },
            tooltip: { enabled: true },
            responsive: [{ breakpoint: 1025, options: { chart: { height: 199 } } }]
        };

        function renderSpark(selector, name) {
            var el = document.querySelector(selector);
            if (!el) return;
            var options = JSON.parse(JSON.stringify(sparkOptions));
            options.series = [{ name: name, data: [40, 50, 65, 40, 40, 65, 40] }];
            new ApexCharts(el, options).render();
        }

        renderSpark('#total_customers', 'Total Users');
        renderSpark('#invoiced_customers', 'Admin Users');
        renderSpark('#new_sale', 'Roles');
        renderSpark('#invoiced_sales', 'Action Logs');
    })();
</script>
@endpush
