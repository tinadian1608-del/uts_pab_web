<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Bunga - Young Flowers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ... CSS Anda tidak berubah ... */
    </style>
</head>

<body>
    <nav class="navbar mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🌸 Young Flowers</a>
        </div>
    </nav>

    <div class="container">
        <div class="card p-4">
            <h3 class="text-success fw-bold mb-4">Edit Data Bouquet: {{ $bouquet->name }}</h3>

            {{-- Ganti $bouquet->id menjadi $bouquet saja. Laravel akan otomatis mengambil ID-nya --}}
            <form action="{{ route('bouquets.update', $bouquet) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Bunga</label>
                    {{-- DIGANTI: dari $bouquets->name menjadi $bouquet->name --}}
                    <input type="text" name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $bouquet->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Harga (Rp)</label>
                    {{-- DIGANTI: dari $bouquets->price menjadi $bouquet->price --}}
                    <input type="number" name="price" id="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $bouquet->price) }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Bunga</label>
                    {{-- DIGANTI: dari $bouquets->description menjadi $bouquet->description --}}
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                        rows="4" placeholder="Jelaskan detail, warna, atau perawatan bunga." required>{{ old('description', $bouquet->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Gambar Bunga (Kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="image" id="image"
                        class="form-control @error('image') is-invalid @enderror">

                    {{-- DIGANTI: dari $bouquets menjadi $bouquet --}}
                    @if ($bouquet->image)
                        <p class="mt-2">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $bouquet->image) }}" alt="{{ $bouquet->name }}"
                            style="max-width: 150px; height: auto;">
                    @endif

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Perbarui</button>
                <a href="{{ route('catalog') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>

</html>
