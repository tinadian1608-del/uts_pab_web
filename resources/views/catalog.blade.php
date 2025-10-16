<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catalog - Young Flowers</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url("{{ asset('images/bg-flowers.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            position: relative;
        }

        /* Overlay agar teks tetap jelas */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.6);
            z-index: -1;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Card bunga */
        .flower-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
        }

        .flower-card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .card img {
            height: 260px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }

        h1 {
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(242, 238, 13, 0.852);
            margin-top: 120px;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
            font-weight: 600;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .description {
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
            min-height: 40px;
        }

        /* Input pencarian */
        #searchInput {
            max-width: 400px;
            border-radius: 20px;
            padding: 10px 20px;
            border: 2px solid #28a745;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="{{ url('/') }}">🌸 Young Flowers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-success" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link active text-success fw-bold" href="{{ route('catalog') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container text-center">
        <h1 class="text-success mb-4">🌸 Koleksi Bunga dan Buket Kami 🌸</h1>

        <!-- Form Pencarian -->
        <div class="mb-4">
            <input
                type="text"
                id="searchInput"
                class="form-control mx-auto shadow-sm"
                placeholder="🔍 Cari bunga di sini..."
            >
        </div>

        <!-- Tombol Tambah Koleksi -->
        <a href="{{ route('flowers.create') }}" class="btn btn-success mb-4">+ Tambah Koleksi Bunga</a>

        <!-- Koleksi Bunga -->
        <div class="row justify-content-center" id="flowerCollection">
            @forelse($flowers as $flower)
                <div class="col-md-3 mb-4 flower-card-item">
                    <div class="card flower-card shadow-sm">
                        <img
                            src="{{ $flower->image ? asset('storage/' . $flower->image) : 'https://cdn-icons-png.flaticon.com/512/616/616408.png' }}"
                            class="card-img-top"
                            alt="{{ $flower->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $flower->name }}</h5>
                            <p class="text-success fw-bold">Rp {{ number_format($flower->price, 0, ',', '.') }}</p>
                            @if($flower->description)
                                <p class="description">{{ $flower->description }}</p>
                            @endif
                            <div class="action-buttons">
                                <a href="{{ route('flowers.edit', $flower->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form action="{{ route('flowers.destroy', $flower->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus koleksi ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p>Tidak ada bunga yang tersedia.</p>
            @endforelse
        </div>

        <!-- Tombol Tambah Koleksi -->
        <a href="{{ route('bouquets.create') }}" class="btn btn-success mb-4">+ Tambah Koleksi Bouquet</a>

        <!-- Koleksi Bunga -->
        <div class="row justify-content-center" id="flowerCollection">
            @forelse($bouquets as $bouquet)
                <div class="col-md-3 mb-4 flower-card-item">
                    <div class="card flower-card shadow-sm">
                        <img
                            src="{{ $bouquet->image ? asset('storage/' . $bouquet->image) : 'https://cdn-icons-png.flaticon.com/512/616/616408.png' }}"
                            class="card-img-top"
                            alt="{{ $bouquet->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $bouquet->name }}</h5>
                            <p class="text-success fw-bold">Rp {{ number_format($bouquet->price, 0, ',', '.') }}</p>
                            @if($bouquet->description)
                                <p class="description">{{ $bouquet->description }}</p>
                            @endif
                            <div class="action-buttons">
                                <a href="{{ route('bouquets.edit', $bouquet->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form action="{{ route('bouquets.destroy', $bouquet->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus koleksi ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p>Tidak ada bunga yang tersedia.</p>
            @endforelse
        </div>
    </div>

    <!-- Script Filter Pencarian -->
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            const input = this.value.toLowerCase();
            const cards = document.querySelectorAll(".flower-card-item");

            cards.forEach(card => {
                const title = card.querySelector(".card-title").textContent.toLowerCase();
                const desc = card.querySelector(".description")?.textContent.toLowerCase() || "";
                if (title.includes(input) || desc.includes(input)) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
