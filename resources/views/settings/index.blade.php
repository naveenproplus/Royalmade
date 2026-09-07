@extends('layout')
@section('title', 'Settings')
@section('breadcrumbs')
    <x-breadcrumbs title="Settings" />
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Application Settings</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="app_date_format" value="{{ old('app_date_format', $settings['app_date_format'] ?? 'Y-m-d') }}">
                    <input type="hidden" name="app_time_format" value="{{ old('app_time_format', $settings['app_time_format'] ?? 'H:i:s') }}">
                    <input type="hidden" name="app_date_time_format" value="{{ old('app_date_time_format', $settings['app_date_time_format'] ?? 'Y-m-d H:i') }}">

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">Display</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="app_index_layout">Index layout</label>
                            <select name="app_index_layout" id="app_index_layout" data-choices class="form-select @error('app_index_layout') is-invalid @enderror">
                                <option value="list" {{ old('app_index_layout', $settings['app_index_layout'] ?? 'list') === 'list' ? 'selected' : '' }}>List</option>
                                <option value="grid" {{ old('app_index_layout', $settings['app_index_layout'] ?? 'list') === 'grid' ? 'selected' : '' }}>Grid</option>
                            </select>
                            <small class="text-muted">Controls how users, roles, and action logs index pages render.</small>
                            @error('app_index_layout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">General Information</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control @error('app_address') is-invalid @enderror" name="app_address" rows="3">{{ old('app_address', $settings['app_address'] ?? '') }}</textarea>
                            @error('app_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">Contact Information</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control @error('app_email') is-invalid @enderror" name="app_email" value="{{ old('app_email', $settings['app_email'] ?? '') }}">
                            @error('app_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" class="form-control @error('app_mobile') is-invalid @enderror" name="app_mobile" value="{{ old('app_mobile', $settings['app_mobile'] ?? '') }}">
                            @error('app_mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control @error('app_whatsapp') is-invalid @enderror" name="app_whatsapp" value="{{ old('app_whatsapp', $settings['app_whatsapp'] ?? '') }}">
                            @error('app_whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">Social Media Links</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Facebook URL</label>
                            <input type="url" class="form-control @error('app_facebook') is-invalid @enderror" name="app_facebook" value="{{ old('app_facebook', $settings['app_facebook'] ?? '') }}" placeholder="https://facebook.com/yourpage">
                            @error('app_facebook')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Instagram URL</label>
                            <input type="url" class="form-control @error('app_instagram') is-invalid @enderror" name="app_instagram" value="{{ old('app_instagram', $settings['app_instagram'] ?? '') }}" placeholder="https://instagram.com/yourprofile">
                            @error('app_instagram')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Twitter URL</label>
                            <input type="url" class="form-control @error('app_twitter') is-invalid @enderror" name="app_twitter" value="{{ old('app_twitter', $settings['app_twitter'] ?? '') }}" placeholder="https://twitter.com/yourhandle">
                            @error('app_twitter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">LinkedIn URL</label>
                            <input type="url" class="form-control @error('app_linkedin') is-invalid @enderror" name="app_linkedin" value="{{ old('app_linkedin', $settings['app_linkedin'] ?? '') }}" placeholder="https://linkedin.com/company/yourcompany">
                            @error('app_linkedin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">Attendance</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input type="hidden" name="attendance_allow_away_from_site" value="0">
                                <input class="form-check-input" type="checkbox" name="attendance_allow_away_from_site" value="1" id="attendance_allow_away_from_site" {{ old('attendance_allow_away_from_site', $settings['attendance_allow_away_from_site'] ?? '0') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="attendance_allow_away_from_site">Allow attendance away from the allocated site</label>
                            </div>
                            <small class="text-muted">When off, the supervisor must punch within the site geofence. Latitude and longitude are always required. Office can still see the exact punch location on Attendance.</small>
                            @error('attendance_allow_away_from_site')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="attendance_geofence_meters">Site geofence (meters)</label>
                            <input type="number" min="50" max="50000" class="form-control @error('attendance_geofence_meters') is-invalid @enderror" name="attendance_geofence_meters" id="attendance_geofence_meters" value="{{ old('attendance_geofence_meters', $settings['attendance_geofence_meters'] ?? 500) }}">
                            <small class="text-muted">Used only when away-from-site attendance is off. Default 500 m.</small>
                            @error('attendance_geofence_meters')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 fw-semibold">Backup</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input type="hidden" name="is_backup" value="0">
                                <input class="form-check-input" type="checkbox" name="is_backup" value="1" id="is_backup" {{ old('is_backup', $settings['is_backup'] ?? '0') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_backup">Enable backup download</label>
                            </div>
                            <small class="text-muted">When enabled, this flag can be used to control backup availability. Backup is shown in the sidebar for users with View Backups permission.</small>
                        </div>
                    </div>

                    @can('Edit Settings')
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-danger">
                            <i class="ri-save-line me-1"></i> Save Settings
                        </button>
                    </div>
                    @endcan
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
