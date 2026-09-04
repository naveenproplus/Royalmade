@extends('admin.layout')
@section('title', ($item ? 'Edit User' : 'Add User'))
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $item ? 'Edit User' : 'Add User' }}" parent="Admin Users" :parent-route="route('admin.users.index')" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">{{ $item ? 'Edit User' : 'Add User' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="{{ $item ? route('admin.users.update', $item->id) : route('admin.users.store') }}">
                    @csrf
                    @if($item)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="text-center">
                                <label class="form-label d-block">Profile Image</label>
                                <div id="image-dropzone" class="border border-dashed rounded d-flex align-items-center justify-content-center flex-column text-center bg-light p-3" style="width: 200px; height: 200px; cursor: pointer;">
                                    <i class="ri-upload-cloud-2-line fs-24 text-muted"></i>
                                    <p class="text-muted mb-0 fs-12">Drag &amp; drop a file here or click</p>
                                    <img id="image-preview" src="" class="img-fluid d-none" alt="">
                                </div>
                                <input type="file" id="image-input" name="image" class="d-none" accept="image/*">
                            </div>
                        </div>
                        @error('image')
                            <div class="invalid-feedback d-block text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $item->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $item->mobile ?? '') }}" required>
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role_id" data-choices class="form-control @error('role_id') is-invalid @enderror" required>
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id', $item->role_id ?? null) == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required>{{ old('address', $item->address ?? '') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State <span class="text-danger">*</span></label>
                            <select name="state_id" id="state" class="form-control @error('state_id') is-invalid @enderror" required>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}" {{ old('state_id', $item->state_id ?? 28) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District <span class="text-danger">*</span></label>
                            <select name="district_id" id="district" data-selected="{{ old('district_id', $item->district_id ?? '') }}" class="form-control @error('district_id') is-invalid @enderror" required>
                                <option value="">Select a District</option>
                            </select>
                            @error('district_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City <span class="text-danger">*</span></label>
                            <select name="city_id" id="city" data-selected="{{ old('city_id', $item->city_id ?? '') }}" class="form-control @error('city_id') is-invalid @enderror" required>
                                <option value="">Select a City</option>
                            </select>
                            @error('city_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pincode <span class="text-danger">*</span></label>
                            <select name="pincode_id" id="pincode" data-selected="{{ old('pincode_id', $item->pincode_id ?? '') }}" class="form-control @error('pincode_id') is-invalid @enderror" required>
                                <option value="">Select a Pincode</option>
                            </select>
                            @error('pincode_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                            <select name="gender" data-choices class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $item->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $item->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Active Status <span class="text-danger">*</span></label>
                            <select name="is_active" data-choices class="form-control @error('is_active') is-invalid @enderror" required>
                                <option value="1" {{ old('is_active', $item->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $item->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password @if(!$item)<span class="text-danger">*</span>@endif</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @if(!$item) required @endif>
                            @if(!$item)
                                <small class="text-muted">Password is required for new users.</small>
                            @else
                                <small class="text-muted">Leave blank to keep current password.</small>
                            @endif
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm New Password @if(!$item)<span class="text-danger">*</span>@endif</label>
                            <input type="password" name="password_confirmation" class="form-control" @if(!$item) required @endif>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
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
    $(document).ready(function () {
        @if(old('image'))
            $("#image-preview").removeClass("d-none").attr("src", "{{ old('image') }}");
            $("#image-dropzone i, #image-dropzone p").hide();
        @elseif($item && $item->profile_photo)
            $("#image-preview").removeClass("d-none").attr("src", "{{ $item->profile_photo }}");
            $("#image-dropzone i, #image-dropzone p").hide();
        @endif
        getDistricts();
    });
</script>
@endpush
