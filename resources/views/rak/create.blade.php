<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rak Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.rak-create-bg {
            min-height: 100vh;
            margin: 0;
            background-color: #1b2a4a;
            background-image: url("{{ asset('images/bg-gudang.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 36px 16px;
        }

        .rak-form-card {
            max-width: 560px;
            margin: 0 auto;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.3);
        }

        .rak-form-header {
            padding: 16px 24px !important;
        }
    </style>
</head>
<body class="rak-create-bg">
    <div class="container">
        <div class="card rak-form-card">
            <div class="card-header bg-primary text-white rak-form-header">
                <h4 class="mb-0 fw-bold">Tambah Data Rak</h4>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('rak.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="kode_rak" class="form-label">Kode Rak</label>
                        <input type="text" name="kode_rak" id="kode_rak" class="form-control" value="{{ old('kode_rak') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="zona" class="form-label">Zona</label>
                        <select name="zona" id="zona" class="form-select" required>
                            <option value="">-- Pilih Zona --</option>
                            <option value="A" {{ old('zona') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('zona') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('zona') == 'C' ? 'selected' : '' }}>C</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('rak.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>