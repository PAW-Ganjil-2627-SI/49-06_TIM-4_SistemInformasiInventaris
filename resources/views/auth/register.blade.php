<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body.register-bg-wrapper {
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

        .register-card {
            width: 100%;
            max-width: 440px;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .register-card-header {
            background-color: #1d6ef2;
            color: #ffffff;
            padding: 18px 24px;
            text-align: center;
        }

        .register-card-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
        }

        .register-card-header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #eff6ff;
        }
    </style>
</head>
<body class="register-bg-wrapper">
    <div class="card register-card">
        <div class="register-card-header">
            <h4>Daftar Akun Gudang</h4>
            <p>Buat akun baru untuk mengakses Sistem Gudang</p>
        </div>

        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                    >
                </div>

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
                        autocomplete="new-password"
                    >
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 mt-4">
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a class="small text-decoration-none" href="{{ route('login') }}">
                            Already registered?
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        REGISTER
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>