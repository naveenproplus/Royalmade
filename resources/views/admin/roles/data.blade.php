@extends('admin.layout')
@section('title', ($item ? 'Edit Role' : 'Add Role'))
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $item ? 'Edit Role' : 'Add Role' }}" parent="Roles & Permissions" :parent-route="route('admin.roles.index')" />
@endsection

@section('content')
@php
    $actions = ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export', 'Password', 'Approve'];
    $selectedPermissionIds = collect(old('permissions', isset($item) ? $item->permissions->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();

    $grouped = collect($permissions)->groupBy(function ($perm) {
        if (isset($perm->model)) {
            return $perm->model;
        }

        $parts = explode(' ', $perm->name, 2);

        return count($parts) > 1 ? $parts[1] : 'Other';
    })->sortKeys();
@endphp

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">{{ $item ? 'Edit Role' : 'Add Role' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ $item ? route('admin.roles.update', $item->id) : route('admin.roles.store') }}">
                    @csrf
                    @if($item)
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="form-label" for="role-name">Role name</label>
                        <input type="text" id="role-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                            <div>
                                <label class="form-label mb-1">Permissions</label>
                                <p class="text-muted mb-0 fs-12">Use <strong>All</strong> to select every permission in a row.</p>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="checkAllPerms" onclick="toggleAllPermissions(this)">
                                <label class="form-check-label" for="checkAllPerms">Select all permissions</label>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                                <thead class="bg-light-subtle">
                                    <tr>
                                        <th>Module</th>
                                        <th class="text-center">All</th>
                                        @foreach($actions as $action)
                                            <th class="text-center">{{ $action }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($grouped as $module => $perms)
                                        @php
                                            $moduleSlug = \Illuminate\Support\Str::slug($module);
                                            $modulePermissionIds = $perms->pluck('id')->all();
                                        @endphp
                                        <tr>
                                            <td class="fw-medium">{{ $module }}</td>
                                            <td class="text-center">
                                                @if(count($modulePermissionIds))
                                                    <div class="form-check d-inline-flex justify-content-center m-0 p-0">
                                                        <input type="checkbox" class="form-check-input row-all-perms" id="row-all-{{ $moduleSlug }}" data-module="{{ $moduleSlug }}" onclick="toggleRowPermissions(this, '{{ $moduleSlug }}')">
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            @foreach($actions as $action)
                                                @php
                                                    $perm = $perms->first(function ($permission) use ($action, $module) {
                                                        return $permission->name === ($action.' '.$module);
                                                    });
                                                @endphp
                                                <td class="text-center">
                                                    @if($perm)
                                                        <div class="form-check d-inline-flex justify-content-center m-0 p-0">
                                                            <input class="form-check-input perm-data" type="checkbox" name="permissions[]" value="{{ $perm->id }}" id="perm{{ $perm->id }}" data-module="{{ $moduleSlug }}" onchange="updateRowAll('{{ $moduleSlug }}')" {{ in_array($perm->id, $selectedPermissionIds, true) ? 'checked' : '' }}>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @error('permissions')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-danger">{{ $item ? 'Update role' : 'Create role' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleAllPermissions(source) {
        document.querySelectorAll('.perm-data, .row-all-perms').forEach(function (checkbox) {
            checkbox.checked = source.checked;
            checkbox.indeterminate = false;
        });
    }

    function toggleRowPermissions(source, module) {
        document.querySelectorAll('.perm-data[data-module="' + module + '"]').forEach(function (checkbox) {
            checkbox.checked = source.checked;
        });
        source.indeterminate = false;
        updateGlobalSelectAll();
    }

    function updateRowAll(module) {
        const rowPermissions = document.querySelectorAll('.perm-data[data-module="' + module + '"]');
        const rowAll = document.querySelector('.row-all-perms[data-module="' + module + '"]');

        if (!rowAll || !rowPermissions.length) {
            return;
        }

        const checkedCount = Array.from(rowPermissions).filter(function (checkbox) {
            return checkbox.checked;
        }).length;

        rowAll.checked = checkedCount === rowPermissions.length;
        rowAll.indeterminate = checkedCount > 0 && checkedCount < rowPermissions.length;
        updateGlobalSelectAll();
    }

    function updateGlobalSelectAll() {
        const allPermissions = document.querySelectorAll('.perm-data');
        const master = document.getElementById('checkAllPerms');

        if (!master || !allPermissions.length) {
            return;
        }

        const checkedCount = Array.from(allPermissions).filter(function (checkbox) {
            return checkbox.checked;
        }).length;

        master.checked = checkedCount === allPermissions.length;
        master.indeterminate = checkedCount > 0 && checkedCount < allPermissions.length;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.row-all-perms').forEach(function (checkbox) {
            updateRowAll(checkbox.dataset.module);
        });
        updateGlobalSelectAll();
    });
</script>
@endpush
