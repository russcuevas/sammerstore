<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="stylesheet" href="{{ asset('assets/login.css') }}">
</head>

<body>

    <div class="login-container">
        <div class="login-visual">
            <div class="visual-decor-1"></div>
            <div class="visual-decor-2"></div>
            <div class="visual-content">
                <img src="{{ asset('image/logo.png') }}" alt="POS Logo"
                    style="max-height: 80px; margin-bottom: 2rem; filter: brightness(0) invert(1);">
                <h1>Reset Your Password.</h1>
                <p>Choose a strong new password to secure your admin account.</p>
            </div>
        </div>

        <div class="login-form-wrapper">
            <div class="login-card">
                <img src="{{ asset('image/logo.png') }}" alt="POS Logo" class="logo-mobile">

                <div class="form-header">
                    <h2>New Password</h2>
                    <p>Enter and confirm your new password below.</p>
                </div>

                <form action="{{ route('admin.password.reset.request') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-4">
                        <label for="password" class="form-label">New password</label>
                        <div class="input-group">
                            <input type="password" class="form-control password-field" id="password" name="password"
                                placeholder="••••••••" required minlength="8" autofocus>
                            <span class="input-group-text toggle-password" data-target="password">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <div class="input-group">
                            <input type="password" class="form-control password-field" id="password_confirmation"
                                name="password_confirmation" placeholder="••••••••" required minlength="8">
                            <span class="input-group-text toggle-password" data-target="password_confirmation">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand">Update password</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    <a href="{{ route('admin.login.page') }}" class="forgot-link">Back to login</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const field = document.getElementById(this.dataset.target);
                const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
                field.setAttribute('type', type);
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        });

        const notyf = new Notyf({
            position: {
                x: 'right',
                y: 'top'
            },
            duration: 4000,
            types: [{
                    type: 'error',
                    background: '#ef4444',
                    icon: {
                        className: 'bi bi-x-circle fs-5 text-white',
                        tagName: 'i'
                    }
                },
                {
                    type: 'success',
                    background: '#10b981',
                    icon: {
                        className: 'bi bi-check-circle fs-5 text-white',
                        tagName: 'i'
                    }
                }
            ]
        });

        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                notyf.success("{!! addslashes(session('success')) !!}");
            @endif

            @if (session('error'))
                notyf.error("{!! addslashes(session('error')) !!}");
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    notyf.error("{!! addslashes($error) !!}");
                @endforeach
            @endif
        });
    </script>
</body>

</html>
