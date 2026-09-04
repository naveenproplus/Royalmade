<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiteRequest;
use App\Models\Client;
use App\Models\Site;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class SiteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Sites');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = index_layout();
        $items = $indexLayout === 'grid'
            ? Site::with('client')->withCount('projects')->withTrashed()->latest()->get()
            : collect();

        return view('sites.index', compact('indexLayout', 'items'));
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Sites');

        $actor = auth()->user();
        $canRestore = $actor && $actor->can('Restore Sites');
        $canEdit = $actor && $actor->can('Edit Sites');
        $canDelete = $actor && $actor->can('Delete Sites');

        $query = Site::query()
            ->select(['id', 'client_id', 'name', 'address', 'is_active', 'deleted_at'])
            ->with(['client:id,name'])
            ->withCount('projects')
            ->withTrashed();

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('client_name', fn ($site) => $site->client?->name ?? '—')
            ->addColumn('status', function ($site) {
                if ($site->trashed()) {
                    return '<span class="badge bg-danger-subtle text-danger">Deleted</span>';
                }
                if (! $site->is_active) {
                    return '<span class="badge bg-warning-subtle text-warning">Inactive</span>';
                }

                return '<span class="badge bg-success-subtle text-success">Active</span>';
            })
            ->addColumn('actions', function ($site) use ($canRestore, $canEdit, $canDelete) {
                $button = '<div class="d-flex gap-2 justify-content-center">';
                if ($site->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('sites.restore', $site->id) . '\', \'Site\')" class="btn btn-light btn-sm" title="Restore"><i class="ri-arrow-go-back-line align-middle fs-18"></i></a>';
                    } else {
                        $button .= '-';
                    }
                } else {
                    if ($canEdit) {
                        $button .= '<a href="' . route('sites.edit', $site->id) . '" class="btn btn-soft-primary btn-sm" title="Edit"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('sites.destroy', $site->id) . '\', \'Site\')" class="btn btn-soft-danger btn-sm" title="Delete"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status', 'actions'])
            ->only(['DT_RowIndex', 'name', 'client_name', 'address', 'projects_count', 'status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('Create Sites');
        $item = null;
        $clients = Client::where('is_active', 1)->orderBy('name')->get();
        $states = State::where('is_active', 1)->get();

        return view('sites.data', compact('item', 'clients', 'states'));
    }

    public function store(SiteRequest $request)
    {
        $this->authorize('Create Sites');
        try {
            DB::beginTransaction();
            Site::create($request->validated());
            DB::commit();

            return redirect()->route('sites.index')->with('success', 'Site created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SiteController@store] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function edit(Site $site)
    {
        $this->authorize('Edit Sites');
        $item = $site;
        $clients = Client::where('is_active', 1)->orderBy('name')->get();
        $states = State::where('is_active', 1)->get();

        return view('sites.data', compact('item', 'clients', 'states'));
    }

    public function update(SiteRequest $request, Site $site)
    {
        $this->authorize('Edit Sites');
        try {
            DB::beginTransaction();
            $site->update($request->validated());
            DB::commit();

            return redirect()->route('sites.index')->with('success', 'Site updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SiteController@update] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Sites');
        try {
            $site = Site::findOrFail($id);
            if ($site->projects()->exists()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete a site that has projects.']);
            }
            $site->delete();

            return response()->json(['success' => true, 'message' => 'Site deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[SiteController@destroy] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()]);
        }
    }

    public function restore($id)
    {
        $this->authorize('Restore Sites');
        try {
            $site = Site::withTrashed()->findOrFail($id);
            $site->restore();

            return response()->json(['success' => true, 'message' => 'Site restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[SiteController@restore] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()], 500);
        }
    }
}
