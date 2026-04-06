<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – WBS Consultation System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { min-height: 100%; }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-color: #1a1a1a;
            background-image: linear-gradient(rgba(0, 0, 0, 0.42), rgba(0, 0, 0, 0.42)),
                url("{{ asset('images/login.png') }}");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.35);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            background: #ed1b24e6;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }
        .login-brand-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: .5rem;
        }
        .login-w-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.45);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        .login-brand-logo {
            height: 64px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.2));
        }
        .form-control:focus {
            border-color: #ed1b24e6;
            box-shadow: 0 0 0 .2rem rgba(26,58,92,.2);
        }
        .btn-login {
            background: #ed1b24e6;
            color: #fff;
            border: none;
            padding: .75rem;
            font-weight: 600;
            border-radius: .5rem;
        }
        .btn-login:hover { background: #ed1b24e6; color: #fff; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="login-card bg-white">
        <div class="login-header">
            <div class="login-brand-row">
                <span class="login-w-circle" aria-hidden="true">W</span>
                @if(file_exists(public_path('images/logo2.png')))
                    <img src="{{ asset('images/logo2.png') }}" class="login-brand-logo" width="240" height="72" alt="WBS Consultation">
                @endif
            </div>
            <h4 class="text-white fw-bold mb-0">WBS Admin Portal</h4>
            <p class="opacity-50 text-white small mb-0">Research Consultation System</p>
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

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-envelope text-muted"></i>
                        </span>
                        <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="admin@wbs.com" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                    </div>
                </div>
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
                    @endif
                </div>
                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Admin Panel
                </button>
            </form>

            <hr class="my-4">
            <div class="text-center">
                <a href="{{ route('home') }}" class="small text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Back to Public Site
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
