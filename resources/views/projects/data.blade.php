@extends('layout')
@section('title', ($item ? 'Edit Project' : 'Add Project'))
@section('breadcrumbs')
    <x-breadcrumbs title="{{ $item ? 'Edit Project' : 'Add Project' }}" parent="Projects" :parent-route="route('projects.index')" />
@endsection

@section('content')
@php
    $selectedClientId = old('client_id', $item?->site?->client_id);
    $selectedSupervisorIds = collect(old('supervisor_ids', $item?->supervisors?->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id)->all();
@endphp
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">{{ $item ? 'Edit Project' : 'Add Project' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ $item ? route('projects.update', $item->id) : route('projects.store') }}">
                    @csrf
                    @if($item)
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client</label>
                            <select id="client_id" class="form-control" data-choices>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ (string) $selectedClientId === (string) $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site <span class="text-danger">*</span></label>
                            <select name="site_id" id="site_id" class="form-control @error('site_id') is-invalid @enderror" required>
                                <option value="">Select Site</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}" {{ old('site_id', $item->site_id ?? '') == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                                @endforeach
                            </select>
                            @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code</label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $item->code ?? '') }}" placeholder="Auto-generated if empty">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Capacity (kW)</label>
                            <input type="number" step="0.01" min="0" name="capacity_kw" class="form-control @error('capacity_kw') is-invalid @enderror" value="{{ old('capacity_kw', $item->capacity_kw ?? '') }}">
                            @error('capacity_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Budget</label>
                            <input type="number" step="0.01" min="0" name="budget" class="form-control @error('budget') is-invalid @enderror" value="{{ old('budget', $item->budget ?? '') }}">
                            @error('budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', optional($item->start_date ?? null)?->format('Y-m-d')) }}">
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', optional($item->end_date ?? null)?->format('Y-m-d')) }}">
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" data-choices class="form-control @error('status') is-invalid @enderror" required>
                                @foreach(\App\Models\Project::STATUSES as $status)
                                    <option value="{{ $status }}" {{ old('status', $item->status ?? 'draft') === $status ? 'selected' : '' }}>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supervisors</label>
                            <select name="supervisor_ids[]" data-choices multiple class="form-control @error('supervisor_ids') is-invalid @enderror">
                                @foreach($supervisors as $supervisor)
                                    <option value="{{ $supervisor->id }}" {{ in_array($supervisor->id, $selectedSupervisorIds, true) ? 'selected' : '' }}>{{ $supervisor->name }} ({{ $supervisor->mobile }})</option>
                                @endforeach
                            </select>
                            @error('supervisor_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @error('supervisor_ids.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('projects.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-danger">{{ $item ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadSites(clientId, selectedSiteId) {
        const $site = $('#site_id');
        $site.html('<option value="">Select Site</option>');
        if (!clientId) {
            return;
        }
        $.get(@json(route('getSites')), { client_id: clientId }, function (sites) {
            (sites || []).forEach(function (site) {
                const selected = String(site.id) === String(selectedSiteId) ? ' selected' : '';
                $site.append('<option value="' + site.id + '"' + selected + '>' + site.name + '</option>');
            });
        });
    }

    $(document).ready(function () {
        const selectedSiteId = @json(old('site_id', $item->site_id ?? ''));
        $('#client_id').on('change', function () {
            loadSites($(this).val(), '');
        });
        if ($('#client_id').val() && $('#site_id option').length <= 1) {
            loadSites($('#client_id').val(), selectedSiteId);
        }
    });
</script>
@endpush
