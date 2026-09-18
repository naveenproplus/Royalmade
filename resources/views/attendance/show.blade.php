@extends('layout')
@section('title', 'Attendance Details')
@section('breadcrumbs')
    <x-breadcrumbs title="Attendance #{{ $attendance->id }}" parent="Attendance" :parent-route="route('attendance.index')" />
@endsection

@php
    $punches = [
        'check_in' => [
            'title' => 'Check in',
            'at' => $attendance->check_in_at,
            'selfie' => $attendance->check_in_selfie_url,
            'latitude' => $attendance->check_in_latitude,
            'longitude' => $attendance->check_in_longitude,
            'map_url' => $attendance->check_in_map_url,
        ],
        'check_out' => [
            'title' => 'Check out',
            'at' => $attendance->check_out_at,
            'selfie' => $attendance->check_out_selfie_url,
            'latitude' => $attendance->check_out_latitude,
            'longitude' => $attendance->check_out_longitude,
            'map_url' => $attendance->check_out_map_url,
        ],
    ];
@endphp

@section('content')
<div class="row">
    <div class="col-xl-8">
        <div class="row">
            @foreach($punches as $key => $punch)
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header border-bottom">
                            <h4 class="card-title mb-0">{{ $punch['title'] }}</h4>
                        </div>
                        <div class="card-body">
                            @if($punch['at'])
                                <p class="mb-2"><span class="text-dark fw-semibold">Time:</span> {{ $punch['at']->format('d-M-Y h:i A') }}</p>
                                @if($punch['selfie'])
                                    <img src="{{ $punch['selfie'] }}" alt="{{ $punch['title'] }} selfie" class="img-fluid rounded border mb-3">
                                @else
                                    <p class="text-muted">Selfie not available.</p>
                                @endif
                                <p class="mb-2"><span class="text-dark fw-semibold">Latitude:</span> {{ $punch['latitude'] }}</p>
                                <p class="mb-2"><span class="text-dark fw-semibold">Longitude:</span> {{ $punch['longitude'] }}</p>
                                @if($attendance->isAwayFromSite($key))
                                    <p class="mb-2">
                                        <span class="badge bg-warning-subtle text-warning">Away from allocated site ({{ round($attendance->distanceFromSiteMeters($key)) }} m)</span>
                                    </p>
                                @elseif($attendance->distanceFromSiteMeters($key) !== null)
                                    <p class="mb-2">
                                        <span class="badge bg-success-subtle text-success">Within site ({{ round($attendance->distanceFromSiteMeters($key)) }} m)</span>
                                    </p>
                                @endif
                                @if($punch['map_url'])
                                    <a href="{{ $punch['map_url'] }}" target="_blank" rel="noopener" class="btn btn-soft-primary btn-sm">
                                        <i class="ri-map-pin-line me-1"></i> Open location
                                    </a>
                                    <div class="mt-3 ratio ratio-16x9">
                                        <iframe
                                            src="https://maps.google.com/maps?q={{ $punch['latitude'] }},{{ $punch['longitude'] }}&z=16&output=embed"
                                            title="{{ $punch['title'] }} location"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                        ></iframe>
                                    </div>
                                @endif
                            @else
                                <p class="text-muted mb-0">Not checked out yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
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
                    <span class="badge {{ $attendance->punch_status === \App\Models\Attendance::PUNCH_COMPLETED ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }}">
                        {{ $attendance->punch_status_label }}
                    </span>
                </p>
                <p class="mb-2"><span class="text-dark fw-semibold">Worked time:</span> {{ $attendance->worked_time_label ?? '—' }}</p>
                @if($attendance->project?->site?->latitude !== null)
                    <p class="mb-0 text-muted fs-13">
                        Allocated site: {{ $attendance->project->site->latitude }}, {{ $attendance->project->site->longitude }}
                    </p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('attendance.index') }}" class="btn btn-light w-100">Back to Attendance</a>
            </div>
        </div>
    </div>
</div>
@endsection
