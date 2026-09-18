<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Projects');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = index_layout();
        $items = $indexLayout === 'grid'
            ? Project::with(['site.client', 'supervisors'])->withTrashed()->latest()->get()
            : collect();

        return view('projects.index', compact('indexLayout', 'items'));
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Projects');

        $actor = auth()->user();
        $canRestore = $actor && $actor->can('Restore Projects');
        $canEdit = $actor && $actor->can('Edit Projects');
        $canDelete = $actor && $actor->can('Delete Projects');

        $query = Project::query()
            ->select(['id', 'site_id', 'name', 'code', 'capacity_mw', 'status', 'deleted_at'])
            ->with(['site:id,name,client_id', 'site.client:id,name'])
            ->withCount('supervisors')
            ->withTrashed();

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('client_name', fn ($project) => $project->site?->client?->name ?? '—')
            ->addColumn('site_name', fn ($project) => $project->site?->name ?? '—')
            ->addColumn('status_badge', function ($project) {
                if ($project->trashed()) {
                    return '<span class="badge bg-danger-subtle text-danger">Deleted</span>';
                }

                $class = match ($project->status) {
                    'active' => 'bg-success-subtle text-success',
                    'on_hold' => 'bg-warning-subtle text-warning',
                    'closed' => 'bg-secondary-subtle text-secondary',
                    default => 'bg-info-subtle text-info',
                };

                return '<span class="badge '.$class.'">'.$project->statusLabel().'</span>';
            })
            ->addColumn('actions', function ($project) use ($canRestore, $canEdit, $canDelete) {
                $button = '<div class="d-flex gap-2 justify-content-center">';
                if ($project->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('projects.restore', $project->id) . '\', \'Project\')" class="btn btn-light btn-sm" title="Restore"><i class="ri-arrow-go-back-line align-middle fs-18"></i></a>';
                    } else {
                        $button .= '-';
                    }
                } else {
                    if ($canEdit) {
                        $button .= '<a href="' . route('projects.edit', $project->id) . '" class="btn btn-soft-primary btn-sm" title="Edit"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('projects.destroy', $project->id) . '\', \'Project\')" class="btn btn-soft-danger btn-sm" title="Delete"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status_badge', 'actions'])
            ->only(['DT_RowIndex', 'name', 'code', 'client_name', 'site_name', 'capacity_mw', 'supervisors_count', 'status_badge', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('Create Projects');
        $item = null;
        $clients = Client::where('is_active', 1)->orderBy('name')->get();
        $sites = Site::where('is_active', 1)->orderBy('name')->get(['id', 'name', 'client_id']);
        $supervisors = User::where('user_type', 'supervisor')->where('is_active', 1)->orderBy('name')->get();

        return view('projects.data', compact('item', 'clients', 'sites', 'supervisors'));
    }

    public function store(ProjectRequest $request)
    {
        $this->authorize('Create Projects');
        try {
            DB::beginTransaction();
            $data = $request->safe()->except(['supervisor_ids', 'client_id']);
            $data['code'] = $this->resolveProjectCode($data);
            $project = Project::create($data);
            $project->supervisors()->sync($request->input('supervisor_ids', []));
            DB::commit();

            return redirect()->route('projects.index')->with('success', 'Project created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[ProjectController@store] QueryException: '.$e->getMessage(), ['exception' => $e]);
            $errorMsg = $e->getCode() == 23000 ? 'Project code already exists.' : 'An error occurred while creating the project.';

            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[ProjectController@store] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function edit(Project $project)
    {
        $this->authorize('Edit Projects');
        $item = $project->load(['site', 'supervisors']);
        $clients = Client::where('is_active', 1)->orderBy('name')->get();
        $sites = Site::where('is_active', 1)->orderBy('name')->get(['id', 'name', 'client_id']);
        $supervisors = User::where('user_type', 'supervisor')->where('is_active', 1)->orderBy('name')->get();

        return view('projects.data', compact('item', 'clients', 'sites', 'supervisors'));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('Edit Projects');
        try {
            DB::beginTransaction();
            $data = $request->safe()->except(['supervisor_ids', 'client_id']);
            $data['code'] = $this->resolveProjectCode($data, $project);
            $project->update($data);
            $project->supervisors()->sync($request->input('supervisor_ids', []));
            DB::commit();

            return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[ProjectController@update] QueryException: '.$e->getMessage(), ['exception' => $e]);
            $errorMsg = $e->getCode() == 23000 ? 'Project code already exists.' : 'An error occurred while updating the project.';

            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[ProjectController@update] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Projects');
        try {
            $project = Project::findOrFail($id);
            $project->delete();

            return response()->json(['success' => true, 'message' => 'Project deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[ProjectController@destroy] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()]);
        }
    }

    public function restore($id)
    {
        $this->authorize('Restore Projects');
        try {
            $project = Project::withTrashed()->findOrFail($id);
            $project->restore();

            return response()->json(['success' => true, 'message' => 'Project restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[ProjectController@restore] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()], 500);
        }
    }

    private function resolveProjectCode(array $data, ?Project $existing = null): string
    {
        if (! empty($data['code'])) {
            return $data['code'];
        }

        $site = Site::query()->find($data['site_id'] ?? $existing?->site_id);

        return Project::makeCode(
            $site?->name ?? 'site',
            $data['name'] ?? $existing?->name ?? 'project',
            $existing?->id
        );
    }
}
