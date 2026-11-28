<x-app-layout>
    <style>
        .gudang-pattern-bg {
            min-height: calc(100vh - 65px);
            padding: 36px 20px;
            background-color: #1b2a4a;
            background-image: url("{{ asset('images/bg-gudang.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .gudang-container {
            max-width: 1040px;
            margin: 0 auto;
        }

        .gudang-page-title {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.65);
        }

        .gudang-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 24px 28px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            margin-bottom: 20px;
        }

        .gudang-card-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .gudang-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 6px 0;
        }

        .gudang-card-desc {
            font-size: 14px;
            color: #4b5563;
            margin: 0;
        }

        .btn-gudang-primary {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gudang-primary:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }

        .btn-gudang-danger {
            display: inline-block;
            background-color: #dc2626;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 9px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-gudang-danger:hover {
            background-color: #b91c1c;
        }
    </style>

    <div class="gudang-pattern-bg">
        <div class="gudang-container">
            <h1 class="gudang-page-title">Dashboard</h1>

            <div class="gudang-card">
                <div class="gudang-card-row">
                    <div>
                        <h2 class="gudang-card-title">Halo, {{ auth()->user()->name ?? 'radit' }}!</h2>
                        <p class="gudang-card-desc">You're logged in!</p>
                    </div>

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-gudang-danger">LOG OUT</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="gudang-card">
                <h2 class="gudang-card-title">Menu Utama Gudang</h2>
                <p class="gudang-card-desc" style="margin-bottom: 16px;">
                    Akses modul pengelolaan inventaris rak gudang tugasmu di sini:
                </p>
                <a href="{{ url('/rak') }}" class="btn-gudang-primary">KELOLA RAK GUDANG</a>
            </div>
        </div>
    </div>
</x-app-layout>