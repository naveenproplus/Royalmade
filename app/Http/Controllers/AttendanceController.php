<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Attendance');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class), $request);
        }

        $projects = Project::orderBy('name')->get(['id', 'name', 'code']);
        $sites = Site::orderBy('name')->get(['id', 'name']);
        $supervisors = User::where('user_type', 'supervisor')->orderBy('name')->get(['id', 'name']);

        return view('attendance.index', compact('projects', 'sites', 'supervisors'));
    }

    public function indexAPI(DataTables $datatables, Request $request)
    {
        $this->authorize('View Attendance');

        $query = Attendance::query()
            ->select([
                'id',
                'user_id',
                'project_id',
                'date',
                'check_in_at',
                'check_in_selfie_path',
                'check_in_latitude',
                'check_in_longitude',
                'check_out_at',
                'check_out_selfie_path',
                'check_out_latitude',
                'check_out_longitude',
            ])
            ->with([
                'supervisor:id,name,email,mobile',
                'project:id,name,code,site_id',
                'project.site:id,name,client_id,latitude,longitude',
                'project.site.client:id,name',
            ]);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date('date'));
        }
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->integer('project_id'));
        }
        if ($request->filled('site_id')) {
            $query->whereHas('project', fn ($q) => $q->where('site_id', $request->integer('site_id')));
        }
        if ($request->filled('supervisor_id')) {
            $query->where('user_id', $request->integer('supervisor_id'));
        }
        if ($request->string('status') === Attendance::PUNCH_CHECKED_IN) {
            $query->whereNull('check_out_at');
        } elseif ($request->string('status') === Attendance::PUNCH_COMPLETED) {
            $query->whereNotNull('check_out_at');
        }

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('supervisor_name', fn ($row) => $row->supervisor?->name ?? '—')
            ->addColumn('project_name', fn ($row) => $row->project?->name ?? '—')
            ->addColumn('site_name', fn ($row) => $row->project?->site?->name ?? '—')
            ->editColumn('date', fn ($row) => optional($row->date)?->format('d-M-Y') ?? '—')
            ->addColumn('check_in', fn ($row) => $this->punchCell($row, 'check_in'))
            ->addColumn('check_out', fn ($row) => $this->punchCell($row, 'check_out'))
            ->addColumn('worked_time', function ($row) {
                return $row->worked_time_label
                    ? e($row->worked_time_label)
                    : '<span class="text-muted">—</span>';
            })
            ->addColumn('status_badge', function ($row) {
                $completed = $row->punch_status === Attendance::PUNCH_COMPLETED;
                $class = $completed
                    ? 'bg-success-subtle text-success'
                    : 'bg-info-subtle text-info';

                return '<span class="badge '.$class.'">'.$row->punch_status_label.'</span>';
            })
            ->addColumn('actions', function ($row) {
                return '<a href="'.route('attendance.show', $row->id).'" class="btn btn-light btn-sm" title="View"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a>';
            })
            ->orderColumn('check_in', function ($query, $order) {
                $query->orderBy('check_in_at', $order);
            })
            ->orderColumn('check_out', function ($query, $order) {
                $query->orderBy('check_out_at', $order);
            })
            ->orderColumn('worked_time', function ($query, $order) {
                $direction = strtolower($order) === 'asc' ? 'asc' : 'desc';
                $query->orderByRaw('TIMESTAMPDIFF(MINUTE, check_in_at, check_out_at) '.$direction);
            })
            ->rawColumns(['check_in', 'check_out', 'worked_time', 'status_badge', 'actions'])
            ->only(['DT_RowIndex', 'supervisor_name', 'project_name', 'site_name', 'date', 'check_in', 'check_out', 'worked_time', 'status_badge', 'actions'])
            ->make(true);
    }

    public function show(Attendance $attendance)
    {
        $this->authorize('View Attendance');
        $attendance->load(['supervisor', 'project.site.client']);

        return view('attendance.show', compact('attendance'));
    }

    private function punchCell(Attendance $row, string $punch): string
    {
        $isOut = $punch === 'check_out';
        $at = $isOut ? $row->check_out_at : $row->check_in_at;
        if (! $at) {
            return '<span class="text-muted">—</span>';
        }

        $url = $isOut ? $row->check_out_selfie_url : $row->check_in_selfie_url;
        $html = e($at->format('h:i A'));
        if ($url) {
            $html .= ' <a href="'.route('attendance.show', $row->id).'"><img src="'.e($url).'" alt="'.($isOut ? 'Check-out' : 'Check-in').' selfie" class="rounded ms-1" width="32" height="32" style="object-fit:cover;"></a>';
        }
        if ($row->isAwayFromSite($punch)) {
            $distance = $row->distanceFromSiteMeters($punch);
            $html .= ' <span class="badge bg-warning-subtle text-warning">Away '.round($distance).' m</span>';
        }

        return $html;
    }
}
