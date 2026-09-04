@extends('layout')
@section('title', 'Supervisors')
@section('breadcrumbs')
    <x-breadcrumbs title="Supervisors" />
@endsection

@section('content')
@if(($indexLayout ?? index_layout()) === 'grid')
    @include('supervisors.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Supervisors</h4>
                    </div>
                    @can('Create Supervisors')
                        <a href="{{ route('supervisors.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> Add Supervisor
                        </a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Projects</th>
                                    <th>Status</th>
                                    @can('Password Supervisors')
                                        <th>Password</th>
                                    @endcan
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
    @php
        $supervisorDtColumns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'name', 'className' => 'text-start'],
            ['data' => 'email', 'className' => 'text-start'],
            ['data' => 'mobile', 'className' => 'text-start'],
            ['data' => 'projects_count', 'className' => 'text-center', 'searchable' => false],
            ['data' => 'status', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
        ];
        if (auth()->user()->can('Password Supervisors')) {
            $supervisorDtColumns[] = ['data' => 'password1', 'className' => 'text-center', 'orderable' => false, 'searchable' => false];
        }
        $supervisorDtColumns[] = ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'];
    @endphp
    @include('partials.datatables', [
        'withButtons' => auth()->user()->can('Export Supervisors'),
        'ajax' => route('supervisors.index'),
        'columns' => $supervisorDtColumns,
    ])
@endpush
@endif
