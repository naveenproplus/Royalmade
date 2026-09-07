<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-topbar-color="light" data-menu-color="light" data-menu-size="default">
<head>
    <meta charset="utf-8" />
    <title>Admin Login | {{ config('app.name', 'Royalmade') }}</title>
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
</head>
<body class="authentication-bg">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="card auth-card">
                        <div class="card-body px-3 py-5">
                            <div class="mx-auto mb-4 text-center auth-logo">
                                <a href="{{ route('login') }}" class="logo-dark">
                                    <img src="{{ asset('admin_assets/assets/images/logo-dark.png') }}" class="auth-brand-logo" alt="{{ config('app.name', 'Royalmade') }}">
                                </a>
                                <a href="{{ route('login') }}" class="logo-light">
                                    <img src="{{ asset('admin_assets/assets/images/logo-light.png') }}" class="auth-brand-logo" alt="{{ config('app.name', 'Royalmade') }}">
                                </a>
                            </div>

                            <h2 class="fw-bold text-center fs-22">Admin Login</h2>
                            <p class="text-muted text-center mt-1 mb-4">Enter your email address and password to sign in.</p>

                            <div class="px-4">
                                <form action="{{ route('login.post') }}" method="POST" class="authentication-form login-form">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="email" id="email" name="email" class="form-control bg-light bg-opacity-50 border-light py-2 @error('email') is-invalid @enderror" placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password</label>
                                        <div class="input-group">
                                            <input type="password" id="password" name="password" class="form-control bg-light bg-opacity-50 border-light py-2 @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                                            <button class="btn btn-light" type="button" id="password-toggle">
                                                <i class="ri-eye-off-line"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="remember">Remember me</label>
                                        </div>
                                    </div>
                                    <div class="mb-1 text-center d-grid">
                                        <button class="btn btn-danger py-2 fw-medium" type="submit">Admin Login</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/vendor.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/app.js') }}"></script>
    <script>
    $(function() {
        $('#password-toggle').on('click', function() {
            const $input = $('#password');
            const $icon = $(this).find('i');
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('ri-eye-off-line').addClass('ri-eye-line');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('ri-eye-line').addClass('ri-eye-off-line');
            }
        });

        refreshCsrfToken();
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) refreshCsrfToken();
        });
        $(window).on('focus', refreshCsrfToken);

        $('.login-form').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            refreshCsrfToken(function() {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                $form.find('input[name="_token"]').val(csrfToken);
                $form[0].submit();
            });
        });

        function refreshCsrfToken(callback) {
            $.ajax({
                url: '{{ route("refresh-csrf") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.csrf_token) {
                        $('meta[name="csrf-token"]').attr('content', response.csrf_token);
                        $('input[name="_token"]').val(response.csrf_token);
                        if (typeof callback === 'function') callback();
                    }
                },
                error: function() {
                    if (typeof callback === 'function') callback();
                }
            });
        }
    });
    </script>
</body>
</html>
