<div class="row">
    @forelse(($items ?? collect()) as $log)
        <div class="col-md-6 col-xl-4">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-18 link-primary fw-semibold">{{ $log->action }}</span>
                        <span class="badge bg-light text-dark fs-12 px-2 py-1">#{{ $log->id }}</span>
                    </div>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Menu : </span> {{ $log->model }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Model ID : </span> {{ $log->refer_id }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">IP : </span> {{ $log->ip }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">User : </span> {{ $log->user->name ?? '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Time : </span> {{ $log->created_at ? $log->created_at->format('d-M-y h:i:s A') : '—' }}</p>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    <a href="{{ route('admin.action-logs.show', $log->id) }}" class="btn btn-primary w-100">View</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No action logs found.</div>
            </div>
        </div>
    @endforelse
</div>
