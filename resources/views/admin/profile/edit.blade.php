@extends('admin.layout')
@section('title', 'Edit Profile')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Edit Profile" parent="My Profile" :parent-route="route('admin.profile.index')" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Profile Photo</h4>
            </div>
            <div class="card-body text-center">
                <img id="image-preview" src="{{ $user->profile_photo }}" alt="Profile" class="rounded-circle avatar-xl img-thumbnail mb-3">
                <input type="file" id="image-input" name="image" class="form-control" form="profile-form" accept="image/*">
                <p class="text-muted fs-12 mt-2 mb-0">Upload JPG/PNG up to 2MB.</p>
                @error('image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Edit Profile Information</h4>
            </div>
            <div class="card-body">
                <form id="profile-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required>
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ $user->roles->first()->name ?? 'N/A' }}" disabled>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select name="state_id" id="state" class="form-control @error('state_id') is-invalid @enderror">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}" {{ old('state_id', $user->state_id ?? 28) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District</label>
                            <select name="district_id" id="district" data-selected="{{ old('district_id', $user->district_id) }}" class="form-control">
                                <option value="">Select District</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City</label>
                            <select name="city_id" id="city" data-selected="{{ old('city_id', $user->city_id) }}" class="form-control">
                                <option value="">Select City</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pincode</label>
                            <select name="pincode_id" id="pincode" data-selected="{{ old('pincode_id', $user->pincode_id) }}" class="form-control">
                                <option value="">Select Pincode</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('admin.profile.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-danger">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Change Password</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Current Password <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-warning">Change Password</button>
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

        getDistricts();
    });
</script>
@endpush
