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
            ->select(['id', 'user_id', 'project_id', 'date', 'status', 'selfie_path', 'latitude', 'longitude', 'marked_at'])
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
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('supervisor_name', fn ($row) => $row->supervisor?->name ?? '—')
            ->addColumn('project_name', fn ($row) => $row->project?->name ?? '—')
            ->addColumn('site_name', fn ($row) => $row->project?->site?->name ?? '—')
            ->editColumn('date', fn ($row) => optional($row->date)?->format('d-M-Y') ?? '—')
            ->addColumn('status_badge', function ($row) {
                $class = $row->status === 'present'
                    ? 'bg-success-subtle text-success'
                    : 'bg-danger-subtle text-danger';

                return '<span class="badge '.$class.'">'.ucfirst($row->status).'</span>';
            })
            ->addColumn('selfie', function ($row) {
                $url = $row->selfie_url;
                if (! $url) {
                    return '—';
                }

                return '<a href="'.route('attendance.show', $row->id).'"><img src="'.e($url).'" alt="Selfie" class="rounded" width="40" height="40" style="object-fit:cover;"></a>';
            })
            ->addColumn('gps', function ($row) {
                if ($row->latitude === null || $row->longitude === null) {
                    return '—';
                }
                $label = number_format((float) $row->latitude, 6).', '.number_format((float) $row->longitude, 6);
                $map = e($row->map_url);
                $html = e($label).' <a href="'.$map.'" target="_blank" rel="noopener" class="ms-1" title="Open map"><i class="ri-map-pin-line"></i></a>';
                if ($row->isAwayFromSite()) {
                    $distance = $row->distanceFromSiteMeters();
                    $html .= ' <span class="badge bg-warning-subtle text-warning">Away '.round($distance).' m</span>';
                }

                return $html;
            })
            ->addColumn('actions', function ($row) {
                return '<a href="'.route('attendance.show', $row->id).'" class="btn btn-light btn-sm" title="View"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a>';
            })
            ->rawColumns(['status_badge', 'selfie', 'gps', 'actions'])
            ->only(['DT_RowIndex', 'supervisor_name', 'project_name', 'site_name', 'date', 'status_badge', 'selfie', 'gps', 'actions'])
            ->make(true);
    }

    public function show(Attendance $attendance)
    {
        $this->authorize('View Attendance');
        $attendance->load(['supervisor', 'project.site.client']);

        return view('attendance.show', compact('attendance'));
    }
}
