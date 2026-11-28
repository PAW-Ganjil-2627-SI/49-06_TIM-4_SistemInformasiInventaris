<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body.forgot-bg-wrapper {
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

        .forgot-card {
            width: 100%;
            max-width: 440px;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .forgot-card-header {
            background-color: #1d6ef2;
            color: #ffffff;
            padding: 18px 24px;
            text-align: center;
        }

        .forgot-card-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
        }

        .forgot-card-header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #eff6ff;
        }
    </style>
</head>
<body class="forgot-bg-wrapper">
    <div class="card forgot-card">
        <div class="forgot-card-header">
            <h4>Lupa Password</h4>
            <p>Reset akses akun Sistem Gudang</p>
        </div>

        <div class="card-body p-4">
            <p class="text-muted small mb-3">
                Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
            </p>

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

            <form method="POST" action="{{ route('password.email') }}">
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
                    >
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 mt-4">
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a class="small text-decoration-none" href="{{ route('login') }}">
                            Kembali ke Login
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="btn btn-primary fw-semibold">
                        EMAIL PASSWORD RESET LINK
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>