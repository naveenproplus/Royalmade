@extends('admin.layout')
@section('title', 'Admin Users')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Admin Users" />
@endsection

@section('content')
@if(($indexLayout ?? admin_index_layout()) === 'grid')
    @include('admin.users.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Admin Users</h4>
                    </div>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                        <i class="ri-add-line"></i> Add User
                    </a>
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
                                    <th>Role</th>
                                    <th>Status</th>
                                    @can('Password Users')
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

@if(($indexLayout ?? admin_index_layout()) !== 'grid')
@push('scripts')
    @php
        $userDtColumns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'name', 'className' => 'text-start'],
            ['data' => 'email', 'className' => 'text-start'],
            ['data' => 'mobile', 'className' => 'text-start'],
            ['data' => 'role_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'status', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
        ];
        if (auth()->user()->can('Password Users')) {
            $userDtColumns[] = ['data' => 'password1', 'className' => 'text-center', 'orderable' => false, 'searchable' => false];
        }
        $userDtColumns[] = ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'];
    @endphp
    @include('admin.partials.datatables', [
        'withButtons' => auth()->user()->can('Export Users'),
        'ajax' => route('admin.users.index'),
        'columns' => $userDtColumns,
    ])
@endpush
@endif
