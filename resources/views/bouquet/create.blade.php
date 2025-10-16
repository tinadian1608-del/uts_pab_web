<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Bunga - Young Flowers</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #d9f7e7;
        }

        .navbar-brand {
            font-weight: bold;
            color: #ee3401 !important;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: #de027b;
            border: none;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🌸 Young Flowers</a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container">
        <div class="card p-4">
            <h3 class="text-success fw-bold mb-4">Tambah Data Bouquet</h3>

            <form action="{{ route('bouquets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Bunga</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Mawar Putih (Pertangkai)" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                        placeholder="Contoh: 8000" value="{{ old('price') }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Bunga</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                        rows="4" placeholder="Jelaskan detail, warna, atau perawatan bunga."
                        required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Bouquet</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('flowers.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>

</html>
