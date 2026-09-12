@extends('layout')
@section('title', 'My Profile')
@section('breadcrumbs')
    <x-breadcrumbs title="Profile" />
@endsection

@php
    $roleName = $user->roles->first()->name ?? ($user->user_type ?? 'N/A');
    $locationParts = array_filter([
        $user->city->name ?? null,
        $user->district->name ?? null,
        $user->state->name ?? null,
    ]);
    $location = $locationParts ? implode(', ', $locationParts) : null;
    $editActive = $errors->any() || session('success') || request()->boolean('edit');
@endphp

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center my-3 gap-3">
                    <img src="{{ $user->profile_photo }}" alt="{{ $user->name }}" class="rounded-circle avatar-xl img-thumbnail">
                    <div>
                        <h3 class="fw-semibold mb-1">{{ $user->name }}</h3>
                        <a href="javascript:void(0);" class="link-primary fw-medium fs-14">{{ $roleName }}</a>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mt-3">
                    <div>
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">Email Address :</p>
                        <p class="mb-0">{{ $user->email ?: '—' }}</p>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-dark fw-semibold fs-16 mb-1">Phone Number :</p>
                        <p class="mb-0">{{ $user->mobile ?: '—' }}</p>
                    </div>
                    <div class="col-lg-4">
                        <p class="text-dark fw-semibold fs-16 mb-1">Location :</p>
                        <p class="mb-0">{{ $location ?: '—' }}</p>
                    </div>
                    <div class="col-lg-2">
                        <p class="text-dark fw-semibold fs-16 mb-1">Status :</p>
                        <p class="mb-0">{{ (int) $user->is_active === 1 ? 'Active' : 'Inactive' }}</p>
                    </div>
                </div>
                @if($user->address)
                    <p class="text-dark fw-semibold fs-16 mb-1">Address :</p>
                    <p class="mb-0">{{ $user->address }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Account Details</h4>
            </div>
            <div class="card-body">
                <div class="row gy-3">
                    <div class="col-sm-4 fw-medium text-muted">Full Name</div>
                    <div class="col-sm-8">{{ $user->name }}</div>
                    <div class="col-sm-4 fw-medium text-muted">Email</div>
                    <div class="col-sm-8">{{ $user->email }}</div>
                    <div class="col-sm-4 fw-medium text-muted">Mobile</div>
                    <div class="col-sm-8">{{ $user->mobile ?: '—' }}</div>
                    <div class="col-sm-4 fw-medium text-muted">Role</div>
                    <div class="col-sm-8">{{ $roleName }}</div>
                    @if($user->gender)
                        <div class="col-sm-4 fw-medium text-muted">Gender</div>
                        <div class="col-sm-8">{{ $user->gender }}</div>
                    @endif
                    @if($location)
                        <div class="col-sm-4 fw-medium text-muted">Location</div>
                        <div class="col-sm-8">{{ $location }}</div>
                    @endif
                    @if($user->pincode)
                        <div class="col-sm-4 fw-medium text-muted">Pincode</div>
                        <div class="col-sm-8">{{ $user->pincode->code }}</div>
                    @endif
                    <div class="col-sm-4 fw-medium text-muted">Joined</div>
                    <div class="col-sm-8">{{ optional($user->created_at)->format('d M, Y') ?? '—' }}</div>
                    <div class="col-sm-4 fw-medium text-muted">Profile</div>
                    <div class="col-sm-8">{{ $profileCompletion }}% complete</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-12">
        <div class="card" id="edit-profile">
            <div class="card-header border-bottom">
                <h4 class="card-title">{{ $editActive ? 'Edit Profile' : 'Quick Edit' }}</h4>
            </div>
            <div class="card-body">
                <form id="profile-form" method="POST" enctype="multipart/form-data" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3 text-center">
                        <img id="image-preview" src="{{ $user->profile_photo }}" alt="Profile" class="rounded-circle avatar-xl img-thumbnail mb-2">
                        <input type="file" id="image-input" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile <span class="text-danger">*</span></label>
                        <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required>
                        @error('mobile')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <select name="state_id" id="state" class="form-control @error('state_id') is-invalid @enderror">
                            <option value="">Select State</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" {{ (string) old('state_id', $user->state_id) === (string) $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">District</label>
                        <select name="district_id" id="district" data-selected="{{ old('district_id', $user->district_id) }}" class="form-control">
                            <option value="">Select District</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <select name="city_id" id="city" data-selected="{{ old('city_id', $user->city_id) }}" class="form-control">
                            <option value="">Select City</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pincode</label>
                        <select name="pincode_id" id="pincode" data-selected="{{ old('pincode_id', $user->pincode_id) }}" class="form-control">
                            <option value="">Select Pincode</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#image-input').on('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#image-preview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });

        if (typeof getDistricts === 'function') {
            getDistricts();
        }
    });
</script>
@endpush
