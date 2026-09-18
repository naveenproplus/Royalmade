@extends('layout')
@section('title', 'Projects')
@section('breadcrumbs')
    <x-breadcrumbs title="Projects" />
@endsection

@section('content')
@if(($indexLayout ?? index_layout()) === 'grid')
    @include('projects.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Projects</h4>
                    </div>
                    @can('Create Projects')
                        <a href="{{ route('projects.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> Add Project
                        </a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>S.No</th>
                                    <th>Project</th>
                                    <th>Code</th>
                                    <th>Client</th>
                                    <th>Site</th>
                                    <th>Capacity (MW)</th>
                                    <th>Supervisors</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@if(($indexLayout ?? index_layout()) !== 'grid')
@push('scripts')
    @include('partials.datatables', [
        'withButtons' => auth()->user()->can('Export Projects'),
        'ajax' => route('projects.index'),
        'columns' => [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'name', 'className' => 'text-start'],
            ['data' => 'code', 'className' => 'text-start'],
            ['data' => 'client_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'site_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'capacity_mw', 'className' => 'text-center'],
            ['data' => 'supervisors_count', 'className' => 'text-center', 'searchable' => false],
            ['data' => 'status_badge', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
            ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'],
        ],
    ])
@endpush
@endif
