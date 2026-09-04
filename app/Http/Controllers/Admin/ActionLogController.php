<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ActionLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Action Logs');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = admin_index_layout();
        $items = $indexLayout === 'grid'
            ? ActionLog::with('user')->latest()->limit(100)->get()
            : collect();
        return view('admin.action-log.index', compact('indexLayout', 'items'));
    }

    // DataTables AJAX endpoint
    public function indexAPI(DataTables $datatables)
    {
        $query = ActionLog::query()
            ->select(['id', 'action', 'model', 'refer_id', 'ip', 'created_at', 'user_id'])
            ->with(['user' => function ($q) {
                $q->select('id', 'name', 'user_type');
                $q->getModel()->setAppends([]);
            }]);

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addColumn('user_name', function ($log) {
                if ($log->user) {
                    $badgeClass = $log->user->user_type == 'admin' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning';
                    return $log->user->name . ' <span class="badge ' . $badgeClass . '">' . $log->user->user_type . '</span>';
                }

                return '-';
            })
            ->editColumn('created_at', function ($log) {
                return $log->created_at ? $log->created_at->format('d-M-y h:i:s A') : '-';
            })
            ->addColumn('view', function ($log) {
                return '<a href="' . route('admin.action-logs.show', $log->id) . '" class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a>';
            })
            ->rawColumns(['view', 'user_name'])
            ->only(['action', 'model', 'refer_id', 'ip', 'created_at', 'user_name', 'view'])
            ->make(true);
    }

    public function show($id)
    {
        $this->authorize('View Action Logs');
        $log = ActionLog::with('user')->findOrFail($id);
        return view('admin.action-log.show', compact('log'));
    }
}
