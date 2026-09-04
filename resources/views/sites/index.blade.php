@extends('layout')
@section('title', 'Sites')
@section('breadcrumbs')
    <x-breadcrumbs title="Sites" />
@endsection

@section('content')
@if(($indexLayout ?? index_layout()) === 'grid')
    @include('sites.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Sites</h4>
                    </div>
                    @can('Create Sites')
                        <a href="{{ route('sites.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> Add Site
                        </a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>S.No</th>
                                    <th>Site</th>
                                    <th>Client</th>
                                    <th>Address</th>
                                    <th>Projects</th>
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
        'withButtons' => auth()->user()->can('Export Sites'),
        'ajax' => route('sites.index'),
        'columns' => [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'name', 'className' => 'text-start'],
            ['data' => 'client_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'address', 'className' => 'text-start'],
            ['data' => 'projects_count', 'className' => 'text-center', 'searchable' => false],
            ['data' => 'status', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
            ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'],
        ],
    ])
@endpush
@endif
