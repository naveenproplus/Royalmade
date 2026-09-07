@extends('layout')
@section('title', 'Attendance Details')
@section('breadcrumbs')
    <x-breadcrumbs title="Attendance #{{ $attendance->id }}" parent="Attendance" :parent-route="route('attendance.index')" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Selfie &amp; GPS</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        @if($attendance->selfie_url)
                            <img src="{{ $attendance->selfie_url }}" alt="Attendance selfie" class="img-fluid rounded border">
                        @else
                            <div class="text-muted">Selfie not available.</div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="mb-2"><span class="text-dark fw-semibold">Marked latitude:</span> {{ $attendance->latitude }}</p>
                        <p class="mb-2"><span class="text-dark fw-semibold">Marked longitude:</span> {{ $attendance->longitude }}</p>
                        @if($attendance->isAwayFromSite())
                            <p class="mb-2">
                                <span class="badge bg-warning-subtle text-warning">Marked away from allocated site ({{ round($attendance->distanceFromSiteMeters()) }} m)</span>
                            </p>
                        @elseif($attendance->distanceFromSiteMeters() !== null)
                            <p class="mb-2">
                                <span class="badge bg-success-subtle text-success">Within site ({{ round($attendance->distanceFromSiteMeters()) }} m)</span>
                            </p>
                        @endif
                        @if($attendance->project?->site?->latitude !== null)
                            <p class="mb-2 text-muted fs-13">
                                Allocated site: {{ $attendance->project->site->latitude }}, {{ $attendance->project->site->longitude }}
                            </p>
                        @endif
                        @if($attendance->map_url)
                            <a href="{{ $attendance->map_url }}" target="_blank" rel="noopener" class="btn btn-soft-primary">
                                <i class="ri-map-pin-line me-1"></i> Open marked location
                            </a>
                            <div class="mt-3 ratio ratio-16x9">
                                <iframe
                                    src="https://maps.google.com/maps?q={{ $attendance->latitude }},{{ $attendance->longitude }}&z=16&output=embed"
                                    title="Attendance location"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                ></iframe>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Details</h4>
            </div>
            <div class="card-body">
                <p class="mb-2"><span class="text-dark fw-semibold">Supervisor:</span> {{ $attendance->supervisor?->name ?? '—' }}</p>
                <p class="mb-2"><span class="text-dark fw-semibold">Mobile:</span> {{ $attendance->supervisor?->mobile ?? '—' }}</p>
                <p class="mb-2"><span class="text-dark fw-semibold">Project:</span> {{ $attendance->project?->name ?? '—' }}</p>
                <p class="mb-2"><span class="text-dark fw-semibold">Client:</span> {{ $attendance->project?->site?->client?->name ?? '—' }}</p>
                <p class="mb-2"><span class="text-dark fw-semibold">Site:</span> {{ $attendance->project?->site?->name ?? '—' }}</p>
                <p class="mb-2"><span class="text-dark fw-semibold">Date:</span> {{ optional($attendance->date)?->format('d-M-Y') }}</p>
                <p class="mb-2">
                    <span class="text-dark fw-semibold">Status:</span>
                    <span class="badge {{ $attendance->status === 'present' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
                <p class="mb-0"><span class="text-dark fw-semibold">Marked at:</span> {{ optional($attendance->marked_at)?->format('d-M-Y h:i A') }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('attendance.index') }}" class="btn btn-light w-100">Back to Attendance</a>
            </div>
        </div>
    </div>
</div>
@endsection
