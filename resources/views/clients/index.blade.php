@extends('layout')
@section('title', 'Clients')
@section('breadcrumbs')
    <x-breadcrumbs title="Clients" />
@endsection

@section('content')
@if(($indexLayout ?? index_layout()) === 'grid')
    @include('clients.grid')
@else
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Clients</h4>
                    </div>
                    @can('Create Clients')
                        <a href="{{ route('clients.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> Add Client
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
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Sites</th>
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
        'withButtons' => auth()->user()->can('Export Clients'),
        'ajax' => route('clients.index'),
        'columns' => [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'name', 'className' => 'text-start'],
            ['data' => 'contact_person', 'className' => 'text-start'],
            ['data' => 'email', 'className' => 'text-start'],
            ['data' => 'mobile', 'className' => 'text-start'],
            ['data' => 'sites_count', 'className' => 'text-center', 'searchable' => false],
            ['data' => 'status', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
            ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'],
        ],
    ])
@endpush
@endif
