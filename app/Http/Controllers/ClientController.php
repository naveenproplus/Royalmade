<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Clients');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        $indexLayout = index_layout();
        $items = $indexLayout === 'grid'
            ? Client::withCount('sites')->withTrashed()->latest()->get()
            : collect();

        return view('clients.index', compact('indexLayout', 'items'));
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Clients');

        $actor = auth()->user();
        $canRestore = $actor && $actor->can('Restore Clients');
        $canEdit = $actor && $actor->can('Edit Clients');
        $canDelete = $actor && $actor->can('Delete Clients');

        $query = Client::query()
            ->select(['id', 'name', 'contact_person', 'email', 'mobile', 'is_active', 'deleted_at'])
            ->withCount('sites')
            ->withTrashed();

        return $datatables->eloquent($query)
            ->skipTotalRecords()
            ->addIndexColumn()
            ->addColumn('status', function ($client) {
                if ($client->trashed()) {
                    return '<span class="badge bg-danger-subtle text-danger">Deleted</span>';
                }
                if (! $client->is_active) {
                    return '<span class="badge bg-warning-subtle text-warning">Inactive</span>';
                }

                return '<span class="badge bg-success-subtle text-success">Active</span>';
            })
            ->addColumn('actions', function ($client) use ($canRestore, $canEdit, $canDelete) {
                $button = '<div class="d-flex gap-2 justify-content-center">';
                if ($client->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('clients.restore', $client->id) . '\', \'Client\')" class="btn btn-light btn-sm" title="Restore"><i class="ri-arrow-go-back-line align-middle fs-18"></i></a>';
                    } else {
                        $button .= '-';
                    }
                } else {
                    if ($canEdit) {
                        $button .= '<a href="' . route('clients.edit', $client->id) . '" class="btn btn-soft-primary btn-sm" title="Edit"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('clients.destroy', $client->id) . '\', \'Client\')" class="btn btn-soft-danger btn-sm" title="Delete"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status', 'actions'])
            ->only(['DT_RowIndex', 'name', 'contact_person', 'email', 'mobile', 'sites_count', 'status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('Create Clients');
        $item = null;

        return view('clients.data', compact('item'));
    }

    public function store(ClientRequest $request)
    {
        $this->authorize('Create Clients');
        try {
            DB::beginTransaction();
            Client::create($request->validated());
            DB::commit();

            return redirect()->route('clients.index')->with('success', 'Client created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[ClientController@store] QueryException: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'An error occurred while creating the client.'])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[ClientController@store] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function edit(Client $client)
    {
        $this->authorize('Edit Clients');
        $item = $client;

        return view('clients.data', compact('item'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->authorize('Edit Clients');
        try {
            DB::beginTransaction();
            $client->update($request->validated());
            DB::commit();

            return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[ClientController@update] Exception: '.$e->getMessage(), ['exception' => $e]);

            return back()->withErrors(['name' => 'Unexpected error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Clients');
        try {
            $client = Client::findOrFail($id);
            if ($client->sites()->exists()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete a client that has sites.']);
            }
            $client->delete();

            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[ClientController@destroy] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()]);
        }
    }

    public function restore($id)
    {
        $this->authorize('Restore Clients');
        try {
            $client = Client::withTrashed()->findOrFail($id);
            $client->restore();

            return response()->json(['success' => true, 'message' => 'Client restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[ClientController@restore] Exception: '.$e->getMessage(), ['exception' => $e]);

            return response()->json(['success' => false, 'message' => 'Unexpected error: '.$e->getMessage()], 500);
        }
    }
}
