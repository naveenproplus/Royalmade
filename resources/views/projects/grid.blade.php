<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="text-dark fw-medium mb-0">{{ ($items ?? collect())->count() }} <span class="text-muted">Projects</span></h5>
            @can('Create Projects')
                <a href="{{ route('projects.create') }}" class="btn btn-success"><i class="ri-add-line"></i> Add Project</a>
            @endcan
        </div>
    </div>
    @forelse(($items ?? collect()) as $project)
        <div class="col-md-6 col-xl-4">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-18 fw-semibold">{{ $project->name }}</span>
                        <span class="badge bg-primary-subtle text-primary fs-12 px-2 py-1">{{ $project->trashed() ? 'Deleted' : $project->statusLabel() }}</span>
                    </div>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Code : </span> {{ $project->code ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Client : </span> {{ $project->site?->client?->name ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Site : </span> {{ $project->site?->name ?: '—' }}</p>
                    <p class="text-muted fw-medium fs-14 mb-0"><span class="text-dark me-1">Supervisors : </span> {{ $project->supervisors->count() }}</p>
                </div>
                <div class="card-footer border-top border-dashed gap-1 hstack">
                    @if($project->trashed())
                        @can('Restore Projects')
                            <a href="javascript:void(0);" onclick="commonRestore('{{ route('projects.restore', $project->id) }}', 'Project')" class="btn btn-light w-100">Restore</a>
                        @endcan
                    @else
                        @can('Edit Projects')
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary w-100">Edit</a>
                        @endcan
                        @can('Delete Projects')
                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('projects.destroy', $project->id) }}', 'Project')" class="btn btn-light w-100">Delete</a>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">No projects found.</div>
            </div>
        </div>
    @endforelse
</div>
