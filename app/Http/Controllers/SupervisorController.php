<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupervisorRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class SupervisorController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Supervisors');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = index_layout();
        $items = $indexLayout === 'grid'
            ? User::where('user_type', 'supervisor')->with('projects')->withTrashed()->latest()->get()
            : collect();

        return view('supervisors.index', compact('indexLayout', 'items'));
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Supervisors');

        $actor = auth()->user();
        $canPassword = $actor && $actor->can('Password Supervisors');
        $canRestore = $actor && $actor->can('Restore Supervisors');
        $canEdit = $actor && $actor->can('Edit Supervisors');
        $canDelete = $actor && $actor->can('Delete Supervisors');

        $select = ['id', 'name', 'email', 'mobile', 'is_active', 'deleted_at'];
        if ($canPassword) {
            $select[] = 'password1';
        }

        $query = User::query()
            ->select($select)
            ->where('user_type', 'supervisor')
            ->withCount('projects')
            ->withTrashed();
        $query->getModel()->setAppends([]);

        $table = $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('status', function ($user) {
                if ($user->trashed()) {
                    return '<span class="badge bg-danger-subtle text-danger">Deleted</span>';
                }
                if ((int) $user->is_active === 0) {
                    return '<span class="badge bg-warning-subtle text-warning">Inactive</span>';
                }

                return '<span class="badge bg-success-subtle text-success">Active</span>';
            })
            ->addColumn('actions', function ($user) use ($canRestore, $canEdit, $canDelete) {
                $button = '<div class="d-flex gap-2 justify-content-center">';
                if ($user->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('supervisors.restore', $user->id) . '\', \'Supervisor\')" class="btn btn-light btn-sm" title="Restore"><i class="ri-arrow-go-back-line align-middle fs-18"></i></a>';
                    } else {
                        $button .= '-';
                    }
                } else {
                    if ($canEdit) {
                        $button .= '<a href="' . route('supervisors.edit', $user->id) . '" class="btn btn-soft-primary btn-sm" title="Edit"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('supervisors.destroy', $user->id) . '\', \'Supervisor\')" class="btn btn-soft-danger btn-sm" title="Delete"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status', 'actions']);

        $only = ['DT_RowIndex', 'name', 'email', 'mobile', 'projects_count', 'status', 'actions'];
        if ($canPassword) {
            $table->addColumn('password1', function ($data) {
                return $data->password1 ? EncryptDecrypt('decrypt', $data->password1) : '';
            });
            $only[] = 'password1';
        }

        return $table->only($only)->make(true);
    }

    public function create()
    {
        $this->authorize('Create Supervisors');
        $item = null;

        return view('supervisors.data', compact('item'));
    }

    public function store(SupervisorRequest $request)
    {
        $this->authorize('Create Supervisors');
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $data['password1'] = EncryptDecrypt('encrypt', $data['password']);
            $data['password'] = Hash::make($data['password']);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')?->store('supervisors', 'public');
            }
            $data['user_type'] = 'supervisor';
            $user = User::create($data);
            $role = Role::firstOrCreate(['name' => 'Project Supervisor', 'guard_name' => 'web']);
            $user->assignRole($role->name);
            DB::commit();

            return redirect()->route('supervisors.index')->with('success', 'Supervisor created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[SupervisorController@store] QueryException: '.$e->getMessage(), ['exception' => $e]);
            $errorMsg = $e->getCode() == 23000 ? 'Email or mobile already exists.' : 'An error occurred while creating the supervisor.';

            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SupervisorController@store] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function edit(User $supervisor)
    {
        $this->authorize('Edit Supervisors');
        $item = $supervisor;

        return view('supervisors.data', compact('item'));
    }

    public function update(SupervisorRequest $request, User $supervisor)
    {
        $this->authorize('Edit Supervisors');
        $data = $request->validated();
        if (! empty($data['password'])) {
            $data['password1'] = EncryptDecrypt('encrypt', $data['password']);
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password'], $data['password1']);
        }
        try {
            DB::beginTransaction();
            if ($request->hasFile('image')) {
                $oldImage = $supervisor->image;
                $data['image'] = $request->file('image')->store('supervisors', 'public');
            }
            $data['user_type'] = 'supervisor';
            $supervisor->update($data);
            $role = Role::firstOrCreate(['name' => 'Project Supervisor', 'guard_name' => 'web']);
            $supervisor->syncRoles([$role->name]);
            DB::commit();
            if (isset($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            return redirect()->route('supervisors.index')->with('success', 'Supervisor updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if (isset($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }
            Log::error('[SupervisorController@update] QueryException: '.$e->getMessage(), ['exception' => $e]);
            $errorMsg = $e->getCode() == 23000 ? 'Email or mobile already exists.' : 'An error occurred while updating the supervisor.';

            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SupervisorController@update] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Supervisors');
        try {
            $user = User::where('user_type', 'supervisor')->findOrFail($id);
            $user->delete();

            return response()->json(['success' => true, 'message' => 'Supervisor deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[SupervisorController@destroy] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()]);
        }
    }

    public function restore($id)
    {
        $this->authorize('Restore Supervisors');
        try {
            $user = User::withTrashed()->where('user_type', 'supervisor')->findOrFail($id);
            $user->restore();

            return response()->json(['success' => true, 'message' => 'Supervisor restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[SupervisorController@restore] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()], 500);
        }
    }
}
