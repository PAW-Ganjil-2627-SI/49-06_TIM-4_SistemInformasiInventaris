<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body.login-bg-wrapper {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-color: #1b2a4a;
            background-image: url("{{ asset('images/bg-gudang.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .login-card-header {
            background-color: #1d6ef2;
            color: #ffffff;
            padding: 18px 24px;
            text-align: center;
        }

        .login-card-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
        }

        .login-card-header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #eff6ff;
        }
    </style>
</head>
<body class="login-bg-wrapper">
    <div class="card login-card">
        <div class="login-card-header">
            <h4>Login Sistem Gudang</h4>
            <p>Masuk untuk mengelola data & rak gudang</p>
        </div>

        <div class="card-body p-4">
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success small mb-3">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-3">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="form-check-input"
                        name="remember"
                    >
                    <label for="remember_me" class="form-check-label small">
                        Remember me
                    </label>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 mt-4">
                    @if (\Illuminate\Support\Facades\Route::has('password.request'))
                        <a class="small text-decoration-none" href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        LOG IN
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>