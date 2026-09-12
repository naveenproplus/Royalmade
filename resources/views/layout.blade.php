<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-topbar-color="light" data-menu-color="light" data-menu-size="default">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Royalmade') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('admin_assets/assets/images/favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('admin_assets/assets/images/favicon.ico') }}?v=2">

    <link href="{{ asset('admin_assets/assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/assets/css/royalmade.css') }}" rel="stylesheet" type="text/css" />

    <script src="{{ asset('admin_assets/assets/js/config.min.js') }}?v=4"></script>
    @stack('styles')
</head>
<body>
<div class="wrapper">
    <header>
        <div class="topbar">
            <div class="container-fluid">
                <div class="navbar-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="topbar-item">
                            <button type="button" class="button-toggle-menu topbar-button">
                                <i class="ri-menu-2-line fs-24"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-1">
                        <div class="topbar-item">
                            <button type="button" class="topbar-button" id="light-dark-mode" title="Toggle light / dark">
                                <i class="ri-moon-line fs-24 light-mode"></i>
                                <i class="ri-sun-line fs-24 dark-mode"></i>
                            </button>
                        </div>

                        <div class="dropdown topbar-item d-none d-lg-flex">
                            <button type="button" class="topbar-button" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line fs-24 fullscreen"></i>
                                <i class="ri-fullscreen-exit-line fs-24 quit-fullscreen"></i>
                            </button>
                        </div>

                        @auth
                        <div class="dropdown topbar-item">
                            <a type="button" class="topbar-button" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle" width="32" src="{{ auth()->user()->profile_photo }}" alt="{{ auth()->user()->name }}">
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">Welcome {{ auth()->user()->name }}!</h6>
                                <a class="dropdown-item" href="{{ route('profile.index') }}">
                                    <iconify-icon icon="solar:user-broken" class="align-middle me-2 fs-18"></iconify-icon>
                                    <span class="align-middle">Profile</span>
                                </a>
                                <div class="dropdown-divider my-1"></div>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <iconify-icon icon="solar:logout-3-broken" class="align-middle me-2 fs-18"></iconify-icon>
                                        <span class="align-middle">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <x-sidebar />

    <div class="page-content">
        <div class="container-fluid">
            @hasSection('breadcrumbs')
                @yield('breadcrumbs')
            @endif
            @yield('content')
        </div>
        <x-footer />
    </div>
</div>

<script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/vendor.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/app.js') }}"></script>

<script>
    (function () {
        function flash(icon, title, text) {
            if (typeof Swal === 'undefined') return;
            Swal.fire({ icon: icon, title: title, text: text, showConfirmButton: false, timer: 1500 });
        }

        @if(session('success'))
            flash('success', 'Success!', @json(session('success')));
        @endif
        @if(session('error'))
            flash('error', 'Error!', @json(session('error')));
        @endif

        window.commonDelete = function (url, label) {
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                icon: 'warning',
                title: 'Delete ' + label + '?',
                text: 'This item will be removed.',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d03f3f'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    credentials: 'same-origin',
                    body: '_method=DELETE'
                }).then(function (response) { return response.json(); }).then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: data.message || 'Deleted', showConfirmButton: false, timer: 1500 });
                        if (window.jQuery && jQuery.fn.DataTable && jQuery.fn.DataTable.isDataTable('#list_table')) {
                            jQuery('#list_table').DataTable().ajax.reload(null, false);
                        } else {
                            window.location.reload();
                        }
                    } else {
                        Swal.fire({ icon: 'error', title: data.message || 'Delete failed' });
                    }
                }).catch(function () {
                    Swal.fire({ icon: 'error', title: 'Delete failed' });
                });
            });
        };

        document.querySelectorAll('.js-no-enter-submit, .page-content form[method="POST"]').forEach(function (form) {
            form.addEventListener('keydown', function (event) {
                if (event.key !== 'Enter') return;
                var tag = (event.target.tagName || '').toLowerCase();
                var type = (event.target.type || '').toLowerCase();
                if (tag === 'textarea' || tag === 'button' || type === 'submit') return;
                event.preventDefault();
            });
        });

        window.commonRestore = function (url, label) {
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                icon: 'question',
                title: 'Restore ' + label + '?',
                showCancelButton: true,
                confirmButtonText: 'Restore'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                }).then(function (response) { return response.json(); }).then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: data.message || 'Restored', showConfirmButton: false, timer: 1500 });
                        if (window.jQuery && jQuery.fn.DataTable && jQuery.fn.DataTable.isDataTable('#list_table')) {
                            jQuery('#list_table').DataTable().ajax.reload(null, false);
                        } else {
                            window.location.reload();
                        }
                    } else {
                        Swal.fire({ icon: 'error', title: data.message || 'Restore failed' });
                    }
                }).catch(function () {
                    Swal.fire({ icon: 'error', title: 'Restore failed' });
                });
            });
        };
    })();
</script>

@can('View Backups')
    <form method="POST" action="{{ route('backup.download') }}" id="backup-download-form" class="d-none">
        @csrf
    </form>
    <div class="modal fade" id="backup-loading-overlay" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="spinner-border text-danger mb-3" role="status" aria-label="Backup in progress"></div>
                    <h5 class="mb-2">Backing up...</h5>
                    <p class="text-muted mb-1">This may take a few minutes. Please wait until the backup is complete.</p>
                    <p class="text-muted mb-0">Do not refresh the page until the backup is complete.</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const trigger = document.getElementById('backup-download-trigger');
            const form = document.getElementById('backup-download-form');
            const overlayEl = document.getElementById('backup-loading-overlay');
            if (!trigger || !form || !overlayEl) return;

            let backupInProgress = false;

            function overlay() {
                return (typeof bootstrap !== 'undefined' && bootstrap.Modal)
                    ? bootstrap.Modal.getOrCreateInstance(overlayEl)
                    : null;
            }

            function getFilename(disposition, fallback) {
                if (!disposition) return fallback;
                const utfMatch = disposition.match(/filename\*=UTF-8''([^;]+)/i);
                if (utfMatch && utfMatch[1]) return decodeURIComponent(utfMatch[1]);
                const plainMatch = disposition.match(/filename=\"?([^\";]+)\"?/i);
                if (plainMatch && plainMatch[1]) return plainMatch[1];
                return fallback;
            }

            function showError(message) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Backup failed', text: message, confirmButtonText: 'OK' });
                    return;
                }
                alert(message);
            }

            trigger.addEventListener('click', async function (event) {
                event.preventDefault();
                if (backupInProgress) return;
                backupInProgress = true;
                const modal = overlay();
                if (modal) modal.show();

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/zip, application/octet-stream, application/json'
                        },
                        credentials: 'same-origin'
                    });

                    const contentType = (response.headers.get('Content-Type') || '').toLowerCase();
                    if (!response.ok) {
                        let message = 'Backup failed. Please try again.';
                        if (contentType.includes('application/json')) {
                            const data = await response.json();
                            message = data.message || message;
                        }
                        throw new Error(message);
                    }
                    if (contentType.includes('application/json') || contentType.includes('text/html')) {
                        throw new Error('Backup failed. Please try again.');
                    }

                    const blob = await response.blob();
                    if (!blob || blob.size === 0) throw new Error('Backup file was empty.');

                    const filename = getFilename(response.headers.get('Content-Disposition'), 'backup.zip');
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    showError(error && error.message ? error.message : 'Backup failed. Please try again.');
                } finally {
                    backupInProgress = false;
                    const modal = overlay();
                    if (modal) modal.hide();
                }
            });
        })();
    </script>
@endcan

@include('components.cropper')
@include('common_script.address-script')
@yield('scripts')
@stack('scripts')
</body>
</html>
