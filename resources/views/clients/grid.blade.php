<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="text-dark fw-medium mb-0">{{ ($items ?? collect())->count() }} <span class="text-muted">Clients</span></h5>
            @can('Create Clients')
                <a href="{{ route('clients.create') }}" class="btn btn-success"><i class="ri-add-line"></i> Add Client</a>
            @endcan
        </div>
    </div>
    @forelse(($items ?? collect()) as $client)
        @php
            if ($client->trashed()) {
                $statusLabel = 'Deleted';
                $statusClass = 'bg-danger text-white';
            } elseif (! $client->is_active) {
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
                        <span class="fs-18 fw-semibold">{{ $client->name }}</span>
                        <span class="badge {{ $statusClass }} fs-12 px-2 py-1">{{ $statusLabel }}</span>
                    </div>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Contact : </span> {{ $client->contact_person ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Email : </span> {{ $client->email ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Mobile : </span> {{ $client->mobile ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Sites : </span> {{ $client->sites_count ?? $client->sites()->count() }}</p>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    @if($client->trashed())
                        @can('Restore Clients')
                            <a href="javascript:void(0);" onclick="commonRestore('{{ route('clients.restore', $client->id) }}', 'Client')" class="btn btn-light w-100">Restore</a>
                        @endcan
                    @else
                        @can('Edit Clients')
                            <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-primary w-100">Edit</a>
                        @endcan
                        @can('Delete Clients')
                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('clients.destroy', $client->id) }}', 'Client')" class="btn btn-light w-100">Delete</a>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No clients found.</div>
            </div>
        </div>
    @endforelse
</div>
