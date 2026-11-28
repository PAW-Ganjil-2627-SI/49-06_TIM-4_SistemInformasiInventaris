<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rak Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4>Edit Data Rak</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('rak.update', $rak->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="kode_rak" class="form-label">Kode Rak</label>
                                <input type="text" class="form-control" id="kode_rak" name="kode_rak" value="{{ old('kode_rak', $rak->kode_rak) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="zona" class="form-label">Zona</label>
                                <select name="zona" id="zona" class="form-control" required>
                                    <option value="">-- Pilih Zona --</option>
                                    <option value="A" {{ (old('zona', $rak->zona) == 'A') ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ (old('zona', $rak->zona) == 'B') ? 'selected' : '' }}>B</option>
                                    <option value="C" {{ (old('zona', $rak->zona) == 'C') ? 'selected' : '' }}>C</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Tersedia" {{ (old('status', $rak->status) == 'Tersedia') ? 'selected' : '' }}>Tersedia</option>
                                    <option value="Terisi" {{ (old('status', $rak->status) == 'Terisi') ? 'selected' : '' }}>Terisi</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('rak.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>