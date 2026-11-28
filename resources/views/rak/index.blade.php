<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rak Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.rak-bg-wrapper {
            min-height: 100vh;
            margin: 0;
            background-color: #1b2a4a;
            background-image: url("{{ asset('images/bg-gudang.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 36px 16px;
        }

        .rak-main-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.3) !important;
        }

        .rak-card-header {
            padding: 16px 24px !important;
        }
    </style>
</head>
<body class="rak-bg-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card rak-main-card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rak-card-header">
                        <h4 class="mb-0 fw-bold">Manajemen Rak Gudang</h4>
                        <!-- Menampilkan info login & role di pojok header card -->
                        <span class="text-white small">Login sebagai: <strong>{{ Auth::user()->name }}</strong> ({{ strtoupper(Auth::user()->role) }})</span>
                    </div>
                    <div class="card-body p-4">
                        <a href="{{ route('rak.create') }}" class="btn btn-success mb-3">+ Tambah Rak</a>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Rak</th>
                                        <th>Zona</th>
                                        <th>Status</th>
                                        <th class="text-center" style="width: 200px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rak as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->kode_rak }}</td>
                                            <td>{{ $item->zona }}</td>
                                            <td>{{ $item->status }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <!-- Tombol Edit (Bisa diakses Admin & Staff) -->
                                                    <a href="{{ route('rak.edit', $item->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>

                                                    <!-- Tombol Hapus HANYA MUNCUL JIKA ADMIN -->
                                                    @if(Auth::user()->role == 'admin')
                                                        <form action="{{ route('rak.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada data rak.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>