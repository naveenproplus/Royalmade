<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\State;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('View Users');
        if($request->ajax()){
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = index_layout();
        $items = $indexLayout === 'grid'
            ? User::where('user_type', 'admin')->where('is_show', 1)->with('roles')->withTrashed()->get()
            : collect();
        return view('users.index', compact('indexLayout', 'items'));
    }

    // API endpoint for DataTables AJAX
    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Users');

        $actor = auth()->user();
        $canPassword = $actor && $actor->can('Password Users');
        $canRestore = $actor && $actor->can('Restore Users');
        $canEdit = $actor && $actor->can('Edit Users');
        $canDelete = $actor && $actor->can('Delete Users');

        $select = ['id', 'name', 'email', 'mobile', 'is_active', 'deleted_at'];
        if ($canPassword) {
            $select[] = 'password1';
        }

        $query = User::query()
            ->select($select)
            ->where('user_type', 'admin')
            ->where('is_show', 1)
            ->with(['roles:id,name'])
            ->withTrashed();
        $query->getModel()->setAppends([]);

        $table = $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('status', function ($user) {
                if ($user->trashed()) {
                    return '<span class="badge bg-danger-subtle text-danger">Deleted</span>';
                } elseif ($user->is_active == 0) {
                    return '<span class="badge bg-warning-subtle text-warning">Inactive</span>';
                }

                return '<span class="badge bg-success-subtle text-success">Active</span>';
            })
            ->addColumn('role_name', function ($data) {
                $role = $data->roles->first();

                return $role ? $role->name : '';
            })
            ->addColumn('actions', function ($user) use ($canRestore, $canEdit, $canDelete) {
                $button = '<div class="d-flex gap-2 justify-content-center">';
                if ($user->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('users.restore', $user->id) . '\', \'User\')" class="btn btn-light btn-sm" title="Restore"><i class="ri-arrow-go-back-line align-middle fs-18"></i></a>';
                    } else {
                        $button .= '-';
                    }
                } else {
                    if ($canEdit) {
                        $button .= '<a href="' . route('users.edit', $user->id) . '" class="btn btn-soft-primary btn-sm" title="Edit"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('users.destroy', $user->id) . '\', \'User\')" class="btn btn-soft-danger btn-sm" title="Delete"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status', 'actions']);

        $only = ['DT_RowIndex', 'name', 'email', 'mobile', 'role_name', 'status', 'actions'];
        if ($canPassword) {
            $table->addColumn('password1', function ($data) {
                return $data->password1 ? EncryptDecrypt('decrypt', $data->password1) : '';
            });
            $only[] = 'password1';
        }

        return $table->only($only)->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('Create Users');
        $item = null;
        $roles = Role::whereNot('id', '1')->whereNot('name', 'Project Supervisor')->get();
        $states = State::where('is_active',1)->get();
        return view('users.data', compact('item', 'roles','states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $this->authorize('Create Users');
        try {
           DB::beginTransaction();
            $data = $request->validated();
            $data['password1'] = EncryptDecrypt("encrypt",$data['password']);
            $data['password'] = Hash::make($data['password']);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')?->store('users', 'public');
            }
            $data['user_type'] = 'admin';
            $user = User::create($data);
            $role = Role::findOrFail($data['role_id']);
            $user->assignRole($role->name);
            DB::commit();
            return redirect()->route('users.index')->with('success', 'User created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[UserController@store] QueryException: ' . $e->getMessage(), ['exception' => $e]);
            $errorMsg = 'An error occurred while creating the user.';
            if ($e->getCode() == 23000) {
                $errorMsg = 'Email or mobile already exists.';
            }
            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[UserController@store] Exception: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['name' => 'Unexpected error: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('Edit Users');
        $item = $user;
        $roles = Role::whereNot('id', '1')->whereNot('name', 'Project Supervisor')->get();
        $states = State::where('is_active',1)->get();
        return view('users.data', compact('item', 'roles','states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $this->authorize('Edit Users');
        $data = $request->validated();
        if (!empty($data['password'])) {
           $data['password1'] = EncryptDecrypt("encrypt",$data['password']);
           $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
            unset($data['password1']);
        }
        try {
            DB::beginTransaction();
            $old = $user->toArray();
            if ($request->hasFile('image')) {
                $oldImage = $user->image;
                $data['image'] = $request->file('image')->store('users', 'public');
            }
            $user->update($data);

            $role = Role::findOrFail($data['role_id']);
            $user->syncRoles([$role->name]);

            DB::commit();

            if (isset($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            return redirect()->route('users.index')->with('success', 'User updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            // Delete uploaded image if transaction failed
            if (isset($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }
            Log::error('[UserController@update] QueryException: ' . $e->getMessage(), ['exception' => $e]);
            $errorMsg = 'An error occurred while updating the user.';
            if ($e->getCode() == 23000) {
                $errorMsg = 'Email or mobile already exists.';
            }
            return back()->withErrors(['name' => $errorMsg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[UserController@update] Exception: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['name' => 'Unexpected error: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorize('Delete Users');
        try {
            $user = User::where('user_type', 'admin')->findOrFail($id);
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[UserController@destroy] Exception: ' . $e->getMessage(), ['exception' => $e]);
            $errorMsg = 'Unexpected error: ' . $e->getMessage();
            return response()->json(['success' => false, 'message' => $errorMsg]);
        }
    }

    /**
     * Restore a soft-deleted user.
     */
    public function restore($id)
    {
        $this->authorize('Restore Users');
        try {
            $user = User::withTrashed()->where('user_type', 'admin')->findOrFail($id);
            $user->restore();
            $message = 'User restored successfully.';
            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            Log::error('[UserController@restore] Exception: ' . $e->getMessage(), ['exception' => $e]);
            $errorMsg = 'Unexpected error: ' . $e->getMessage();
            return response()->json(['success' => false, 'message' => $errorMsg], 500);
        }
    }
}
