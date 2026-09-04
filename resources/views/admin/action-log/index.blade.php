@extends('admin.layout')
@section('title', 'Action Logs')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Action Logs" />
@endsection

@section('content')
@if(($indexLayout ?? admin_index_layout()) === 'grid')
    @include('admin.action-log.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Action Logs</h4>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>Action</th>
                                    <th>Menu</th>
                                    <th>Model ID</th>
                                    <th>IP</th>
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>View</th>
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
@include('admin.partials.datatables', ['withButtons' => true])
<script>
$(function() {
    window.initAdminDataTable('#list_table', {
        ajax: window.location.href,
        columns: [
            { data: 'action', name: 'action' },
            { data: 'model', name: 'model' },
            { data: 'refer_id', name: 'refer_id' },
            { data: 'ip', name: 'ip' },
            { data: 'created_at', name: 'created_at' },
            { data: 'user_name', name: 'user_name', orderable: false, searchable: false },
            { data: 'view', name: 'view', orderable: false, searchable: false, className: 'text-center' },
        ],
        order: [[0, 'desc']],
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
    });
});
</script>
@endpush
@endif
