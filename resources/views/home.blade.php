<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Young Flowers | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            color: #333;
            background-image:url('https://cdn.pixabay.com/photo/2021/01/20/08/08/orchids-5933396_1280.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed; /* efek parallax */
        }

        /* Overlay lembut di seluruh halaman */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(1px);
            z-index: -1;
        }

        /* Navbar */
        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.85) !important;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            color: #2e7d32;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            text-shadow: 1px 1px 8px rgba(255, 255, 255, 0.8);
        }

        .hero p {
            font-size: 1.2rem;
            color: #333;
        }

        .btn-custom {
            background-color: #2e7d32;
            color: white;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #256428;
            transform: scale(1.05);
        }

        /* Feature cards */
        .feature {
            padding: 80px 0;
        }

        .card {
            border: none;
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        footer {
            background-color: rgba(46, 125, 50, 0.9);
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 80px;
            backdrop-filter: blur(4px);
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="{{ url('/') }}">🌸 Young Flowers</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active text-success" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" data-aos="fade-up">
        <div class="container">
            <h1 data-aos="zoom-in">Welcome to Young Flowers 🌸 </h1>
            <p data-aos="fade-up" data-aos-delay="200">
                Temukan keindahan bunga segar untuk setiap momen berharga Anda 🌸
            </p>
            <a href="{{ route('catalog') }}" class="btn btn-custom mt-3" data-aos="zoom-in" data-aos-delay="300">Lihat Koleksi Kami</a>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="feature">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4" data-aos="fade-right">
                    <div class="card p-4 shadow-sm">
                        <h4 class="text-success">Fresh Everyday</h4>
                        <p>Bunga-bunga kami selalu segar setiap hari dengan perawatan terbaik.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="card p-4 shadow-sm">
                        <h4 class="text-success">Custom Bouquet</h4>
                        <p>Buat buket sesuai keinginan Anda untuk hadiah istimewa.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-left">
                    <div class="card p-4 shadow-sm">
                        <h4 class="text-success">Fast Delivery</h4>
                        <p>Pesanan Anda akan sampai dengan cepat dan aman di tujuan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer data-aos="fade-up">
        <p>&copy; 2025 Young Flowers | Made with 💚 in Merauke</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
