<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – WBS Consultation System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <style>
        :root{
            --wbs-primary: #d91f2a;
            --wbs-primary-deep: #8f1520;
            --wbs-navy: #0c1f33;
            --wbs-accent: #f5eee2;
        }
        html, body { min-height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            margin: 0;
            color: #0f172a;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0) 40%),
                radial-gradient(circle at bottom right, rgba(12, 31, 51, 0.22), rgba(12, 31, 51, 0) 42%),
                linear-gradient(135deg, #d91f2a 0%, #8f1520 60%, #0c1f33 100%);
        }
        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
        }
        .login-card {
            border: none;
            border-radius: 1.15rem;
            box-shadow: 0 20px 60px rgba(12, 31, 51, 0.16);
            overflow: hidden;
            background: #fff;
            width: min(500px, 100%);
        }
        .login-header {
            background: linear-gradient(135deg, #ffffff 0%, #fff6f6 100%);
            border-bottom: 1px solid #f1f5f9;
            padding: 1.55rem 1.4rem 1.15rem;
            text-align: center;
        }
        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: .8rem;
            padding: .4rem .75rem;
            box-shadow: 0 6px 20px rgba(12, 31, 51, 0.07);
            margin-bottom: .75rem;
        }
        .brand-logo-wrap img {
            display: block;
            width: auto;
            height: 76px;
            max-width: min(360px, 72vw);
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }
        .login-header h4 { color: #111827; margin-bottom: .2rem; }
        .login-header p { color: #6b7280 !important; opacity: 1 !important; margin-bottom: 0; }
        .login-card .form-label { color: #374151; }
        .form-control:focus {
            border-color: var(--wbs-primary);
            box-shadow: 0 0 0 .2rem rgba(217,31,42,.14);
        }
        .btn-login {
            background: var(--wbs-primary);
            color: #fff;
            border: none;
            padding: .75rem;
            font-weight: 600;
            border-radius: .5rem;
        }
        .btn-login:hover { background: var(--wbs-primary-deep); color: #fff; }
        .toggle-password {
            border-left: 0;
            background: #f8f9fa;
        }
        @media (max-width: 991px) {
            .brand-logo-wrap img { height: 66px; }
        }
    </style>
</head>
<body>
<div class="login-shell">
    <div class="login-card">
        <div class="login-header">
            <div class="brand-logo-wrap">
                @if(file_exists(public_path('images/logo2.png')))
                    <img src="{{ asset('images/logo2.png') }}" alt="WBS Consultation">
                @elseif(file_exists(public_path('images/logo1.png')))
                    <img src="{{ asset('images/logo1.png') }}" alt="WBS Consultation">
                @endif
            </div>
            <h4 class="fw-bold">WBS Admin Portal</h4>
            <p class="small">Sign in to continue</p>
        </div>
        <div class="p-4">
                @if(session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger small">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">* Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="Email Address" required autofocus id="email">
                        </div>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">* Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                                   placeholder="Password" required id="password">
                            <button class="btn toggle-password" type="button" id="togglePassword" aria-label="Show password">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot Password? Reset</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="small text-decoration-none text-muted">Back to Public Site</a>
                </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var pwdInput = document.getElementById('password');
        var toggleBtn = document.getElementById('togglePassword');
        var toggleIcon = document.getElementById('togglePasswordIcon');
        var form = document.getElementById('loginForm');
        var emailInput = document.getElementById('email');

        if (toggleBtn && pwdInput) {
            toggleBtn.addEventListener('click', function () {
                var isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                toggleIcon.classList.toggle('bi-eye', !isHidden);
                toggleIcon.classList.toggle('bi-eye-slash', isHidden);
                toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            });
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                var valid = true;
                if (emailInput) {
                    emailInput.classList.remove('is-invalid');
                    var email = (emailInput.value || '').trim();
                    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
                        emailInput.classList.add('is-invalid');
                        valid = false;
                    }
                }
                if (pwdInput) {
                    pwdInput.classList.remove('is-invalid');
                    if (!(pwdInput.value || '').trim()) {
                        pwdInput.classList.add('is-invalid');
                        valid = false;
                    }
                }
                if (!valid) e.preventDefault();
            });
        }
    })();
</script>
</body>
</html>
