<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="text-dark fw-medium mb-0">{{ ($items ?? collect())->count() }} <span class="text-muted">Roles</span></h5>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-success"><i class="ri-add-line"></i> Add Role</a>
        </div>
    </div>
    @forelse(($items ?? collect()) as $role)
        @php
            $statusLabel = $role->trashed() ? 'Deleted' : 'Active';
            $statusClass = $role->trashed() ? 'bg-danger text-white' : 'bg-success text-white';
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-18 link-primary fw-semibold">{{ $role->name }}</span>
                        <span class="badge {{ $statusClass }} fs-12 px-2 py-1">{{ $statusLabel }}</span>
                    </div>
                    <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Permissions : </span> {{ $role->permissions->count() }}</p>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    @if($role->name === 'Admin Developing-Team')
                        <span class="text-muted">—</span>
                    @elseif($role->trashed())
                        @can('Restore Roles')
                            <a href="javascript:void(0);" onclick="commonRestore('{{ route('admin.roles.restore', $role->id) }}', 'Role')" class="btn btn-light w-100">Restore</a>
                        @endcan
                    @else
                        @can('Edit Roles')
                            <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-primary w-100">Edit</a>
                        @endcan
                        @can('Delete Roles')
                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('admin.roles.destroy', $role->id) }}', 'Role')" class="btn btn-light w-100">Delete</a>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No roles found.</div>
            </div>
        </div>
    @endforelse
</div>
