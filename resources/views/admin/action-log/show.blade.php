@extends('admin.layout')
@section('title', 'Action Log Details')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Log #{{ $log->id }}" parent="Action Logs" :parent-route="route('admin.action-logs.index')" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center my-3 gap-3">
                    <img src="{{ $log->user?->profile_photo ?? asset('admin_assets/assets/images/logo-sm.png') }}" alt="" class="rounded-circle avatar-xl img-thumbnail">
                    <div>
                        <h3 class="fw-semibold mb-1">{{ $log->user->name ?? 'Unknown user' }}</h3>
                        @if($log->user)
                            <span class="badge {{ $log->user->user_type == 'admin' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning' }}">{{ $log->user->user_type }}</span>
                        @endif
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">Action :</p>
                        <p class="mb-0">{{ $log->action }}</p>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">Model :</p>
                        <p class="mb-0">{{ $log->model }}</p>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">Model ID :</p>
                        <p class="mb-0">{{ $log->refer_id }}</p>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">IP :</p>
                        <p class="mb-0">{{ $log->ip }}</p>
                    </div>
                </div>

                <p class="text-dark fw-semibold fs-16 mb-1">Time :</p>
                <p class="mb-0">{{ $log->created_at ? $log->created_at->format('d-M-y h:i:s A') : '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Log #{{ $log->id }}</h4>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.action-logs.index') }}" class="btn btn-light w-100">Back to Logs</a>
            </div>
        </div>
    </div>
</div>

@if(in_array($log->action, ['update', 'updated']) && $log->old_data && $log->new_data)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Changed Fields</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>Field</th>
                                <th>Old Value</th>
                                <th>New Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldData = is_array($log->old_data) ? $log->old_data : json_decode(json_encode($log->old_data), true);
                                $newData = is_array($log->new_data) ? $log->new_data : json_decode(json_encode($log->new_data), true);
                                $changedFields = [];

                                foreach ($newData as $key => $newValue) {
                                    $oldValue = $oldData[$key] ?? null;
                                    if ($oldValue != $newValue && !in_array($key, ['updated_at', 'password', 'remember_token'])) {
                                        $changedFields[$key] = [
                                            'old' => $oldValue,
                                            'new' => $newValue
                                        ];
                                    }
                                }
                            @endphp

                            @forelse($changedFields as $field => $values)
                                <tr>
                                    <td class="fw-medium">{{ ucwords(str_replace('_', ' ', $field)) }}</td>
                                    <td><span class="badge bg-danger-subtle text-danger">{{ is_array($values['old']) ? json_encode($values['old']) : ($values['old'] ?? 'null') }}</span></td>
                                    <td><span class="badge bg-success-subtle text-success">{{ is_array($values['new']) ? json_encode($values['new']) : ($values['new'] ?? 'null') }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No changes detected</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Old Data</h4>
            </div>
            <div class="card-body">
                <pre class="p-3 border rounded bg-light mb-0 overflow-auto">{{ json_encode($log->old_data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">New Data</h4>
            </div>
            <div class="card-body">
                <pre class="p-3 border rounded bg-light mb-0 overflow-auto">{{ json_encode($log->new_data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
    </div>
</div>
@endsection
