<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="text-dark fw-medium mb-0">{{ ($items ?? collect())->count() }} <span class="text-muted">Sites</span></h5>
            @can('Create Sites')
                <a href="{{ route('sites.create') }}" class="btn btn-success"><i class="ri-add-line"></i> Add Site</a>
            @endcan
        </div>
    </div>
    @forelse(($items ?? collect()) as $site)
        @php
            if ($site->trashed()) {
                $statusLabel = 'Deleted';
                $statusClass = 'bg-danger text-white';
            } elseif (! $site->is_active) {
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-18 fw-semibold">{{ $site->name }}</span>
                        <span class="badge {{ $statusClass }} fs-12 px-2 py-1">{{ $statusLabel }}</span>
                    </div>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Client : </span> {{ $site->client?->name ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Address : </span> {{ $site->address ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Projects : </span> {{ $site->projects_count ?? $site->projects()->count() }}</p>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    @if($site->trashed())
                        @can('Restore Sites')
                            <a href="javascript:void(0);" onclick="commonRestore('{{ route('sites.restore', $site->id) }}', 'Site')" class="btn btn-light w-100">Restore</a>
                        @endcan
                    @else
                        @can('Edit Sites')
                            <a href="{{ route('sites.edit', $site->id) }}" class="btn btn-primary w-100">Edit</a>
                        @endcan
                        @can('Delete Sites')
                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('sites.destroy', $site->id) }}', 'Site')" class="btn btn-light w-100">Delete</a>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No sites found.</div>
            </div>
        </div>
    @endforelse
</div>
