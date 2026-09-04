@extends('admin.layout')
@section('title', 'Roles & Permissions')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Roles & Permissions" />
@endsection

@section('content')
@if(($indexLayout ?? admin_index_layout()) === 'grid')
    @include('admin.roles.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Roles</h4>
                    </div>
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-success">
                        <i class="ri-add-line"></i> Add Role
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>S.No</th>
                                    <th>Role Name</th>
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

@if(($indexLayout ?? admin_index_layout()) !== 'grid')
@push('scripts')
@include('admin.partials.datatables', ['withButtons' => auth()->user()->can('Export Roles')])
<script>
$(function() {
    window.initAdminDataTable('#list_table', {
        ajax: '{{ route('admin.roles.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status', className: 'text-center', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', className: 'text-center', orderable: false, searchable: false },
        ],
        order: [[1, 'asc']],
        @can('Export Roles')
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        @endcan
    });
});
</script>
@endpush
@endif
