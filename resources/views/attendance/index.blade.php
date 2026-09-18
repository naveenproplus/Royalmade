@extends('layout')
@section('title', 'Attendance')
@section('breadcrumbs')
    <x-breadcrumbs title="Attendance" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title mb-0">Supervisor Attendance</h4>
            </div>
            <div class="card-body border-bottom">
                <form id="attendance-filters" class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Date</label>
                        <input type="date" id="filter_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Project</label>
                        <select id="filter_project_id" class="form-control" data-choices>
                            <option value="">All projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}{{ $project->code ? ' ('.$project->code.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Site</label>
                        <select id="filter_site_id" class="form-control" data-choices>
                            <option value="">All sites</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Supervisor</label>
                        <select id="filter_supervisor_id" class="form-control" data-choices>
                            <option value="">All supervisors</option>
                            @foreach($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select id="filter_status" class="form-control" data-choices>
                            <option value="">All</option>
                            <option value="checked_in">Checked in</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="list_table" class="table align-middle text-nowrap table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>S.No</th>
                                <th>Supervisor</th>
                                <th>Project</th>
                                <th>Site</th>
                                <th>Date</th>
                                <th>Check in</th>
                                <th>Check out</th>
                                <th>Worked time</th>
                                <th>Status</th>
                                <th>View</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('partials.datatables', [
        'withButtons' => auth()->user()->can('Export Attendance'),
        'ajax' => route('attendance.index'),
        'ajaxData' => [
            'date' => '#filter_date',
            'project_id' => '#filter_project_id',
            'site_id' => '#filter_site_id',
            'supervisor_id' => '#filter_supervisor_id',
            'status' => '#filter_status',
        ],
        'columns' => [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ['data' => 'supervisor_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'project_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'site_name', 'className' => 'text-start', 'orderable' => false, 'searchable' => false],
            ['data' => 'date', 'className' => 'text-center'],
            ['data' => 'check_in', 'className' => 'text-start', 'orderable' => true, 'searchable' => false],
            ['data' => 'check_out', 'className' => 'text-start', 'orderable' => true, 'searchable' => false],
            ['data' => 'worked_time', 'className' => 'text-center', 'orderable' => true, 'searchable' => false],
            ['data' => 'status_badge', 'className' => 'text-center', 'orderable' => false, 'searchable' => false],
            ['data' => 'actions', 'orderable' => false, 'className' => 'text-center'],
        ],
        'order' => [[4, 'desc']],
    ])
    <script>
        $(function () {
            $('#attendance-filters').on('change', 'input, select', function () {
                if ($.fn.DataTable.isDataTable('#list_table')) {
                    $('#list_table').DataTable().ajax.reload();
                }
            });
        });
    </script>
@endpush
