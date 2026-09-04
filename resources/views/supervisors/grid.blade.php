<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="text-dark fw-medium mb-0">{{ ($items ?? collect())->count() }} <span class="text-muted">Supervisors</span></h5>
            @can('Create Supervisors')
                <a href="{{ route('supervisors.create') }}" class="btn btn-success"><i class="ri-add-line"></i> Add Supervisor</a>
            @endcan
        </div>
    </div>
    @forelse(($items ?? collect()) as $user)
        @php
            if ($user->trashed()) {
                $statusLabel = 'Deleted';
                $statusClass = 'bg-danger text-white';
            } elseif ((int) $user->is_active === 0) {
                $statusLabel = 'Inactive';
                $statusClass = 'bg-warning text-dark';
            } else {
                $statusLabel = 'Active';
                $statusClass = 'bg-success text-white';
            }
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="customer-bg rounded position-relative">
                        <img src="{{ $user->profile_photo }}" alt="{{ $user->name }}" class="avatar-xl border border-light border-3 rounded-circle position-absolute top-100 start-0 translate-middle ms-5">
                    </div>
                    <div class="mt-5 pt-3 ms-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fs-18 fw-semibold">{{ $user->name }}</span>
                            <span class="badge {{ $statusClass }} fs-12 px-2 py-1">{{ $statusLabel }}</span>
                        </div>
                        <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Email : </span> {{ $user->email }}</p>
                        <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Mobile : </span> {{ $user->mobile ?: '—' }}</p>
                        <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Projects : </span> {{ $user->projects->count() }}</p>
                    </div>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    @if($user->trashed())
                        @can('Restore Supervisors')
                            <a href="javascript:void(0);" onclick="commonRestore('{{ route('supervisors.restore', $user->id) }}', 'Supervisor')" class="btn btn-light w-100">Restore</a>
                        @endcan
                    @else
                        @can('Edit Supervisors')
                            <a href="{{ route('supervisors.edit', $user->id) }}" class="btn btn-primary w-100">Edit</a>
                        @endcan
                        @can('Delete Supervisors')
                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('supervisors.destroy', $user->id) }}', 'Supervisor')" class="btn btn-light w-100">Delete</a>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No supervisors found.</div>
            </div>
        </div>
    @endforelse
</div>
