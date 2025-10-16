<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About Us - Young Flowers</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url("{{ asset('images/bg-flowers.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            color: #2e7d32 !important;
        }

        .navbar-nav .nav-link {
            color: #333;
            font-weight: 500;
            margin-left: 10px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #2e7d32 !important;
        }

        /* Section About */
        .about-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 140px 20px 100px;
        }

        .about-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
            padding: 70px 60px;
            max-width: 950px;
            width: 100%;
            text-align: center;
            transition: all 0.4s ease;
        }

        .about-card:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateY(-6px);
        }

        .about-card h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 30px;
        }

        .about-card p {
            font-size: 1.15rem;
            color: #333;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        /* Testimoni Section */
        .testimoni-section {
            text-align: center;
            padding: 100px 20px;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
        }

        .testimoni-section h2 {
            font-size: 2.5rem;
            color: #2e7d32;
            font-weight: 700;
            margin-bottom: 50px;
        }

        .testimoni-card {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
            padding: 30px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .testimoni-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.55);
        }

        .testimoni-card img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2e7d32;
            margin-bottom: 15px;
        }

        .testimoni-name {
            font-weight: 600;
            color: #2e7d32;
        }

        .testimoni-text {
            color: #333;
            font-size: 1.05rem;
            margin-top: 10px;
            line-height: 1.6;
        }

        .stars {
            color: #FFD700;
            margin-bottom: 8px;
        }

        /* Footer */
        footer {
            background: rgba(46, 125, 50, 0.95);
            color: white;
            text-align: center;
            padding: 25px 0;
            font-size: 1rem;
            margin-top: 60px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }

        /* Animasi */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .about-card {
                padding: 50px 30px;
            }
            .about-card h1 {
                font-size: 2.2rem;
            }
            .testimoni-section h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🌸 Young Flowers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ABOUT SECTION -->
    <section class="about-section">
        <div class="about-card fade-in">
            <h1>About Young Flowers</h1>
            <p>
                Young Flowers adalah toko bunga lokal yang didirikan dengan cinta dan dedikasi
                untuk menghadirkan keindahan melalui setiap kelopak bunga. Kami berdiri sejak tahun 2020,
                dan telah melayani berbagai momen spesial dengan rangkaian bunga segar terbaik.
            </p>
            <p>
                Kami percaya setiap bunga memiliki cerita — dari kasih sayang, kebahagiaan,
                hingga harapan. Itulah mengapa kami berkomitmen untuk memberikan layanan terbaik,
                desain kreatif, dan pengalaman yang tak terlupakan bagi setiap pelanggan kami.
            </p>
        </div>
    </section>

    <!-- TESTIMONI SECTION -->
    <section class="testimoni-section fade-in">
        <div class="container">
            <h2>💬 Apa Kata Pelanggan Kami 💬</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="testimoni-card text-center">
                        <img src="{{ asset('images/user1.jpg') }}" alt="Pelanggan">
                        <div class="stars">
                            ★★★★★
                        </div>
                        <p class="testimoni-text">
                            “Pelayanan cepat dan bunganya segar banget! Buketnya cantik dan wangi, cocok buat hadiah ulang tahun.”
                        </p>
                        <p class="testimoni-name">– Rina Kusuma</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testimoni-card text-center">
                        <img src="{{ asset('images/user2.jpg') }}" alt="Pelanggan">
                        <div class="stars">
                            ★★★★★
                        </div>
                        <p class="testimoni-text">
                            “Saya pesan untuk acara lamaran, hasilnya indah sekali! Terima kasih Young Flowers, recommended banget!”
                        </p>
                        <p class="testimoni-name">– Dimas Pratama</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testimoni-card text-center">
                        <img src="{{ asset('images/user3.jpg') }}" alt="Pelanggan">
                        <div class="stars">
                            ★★★★★
                        </div>
                        <p class="testimoni-text">
                            “Desain buketnya unik dan rapi, staff-nya juga ramah banget. Pokoknya gak nyesel beli di sini 💐.”
                        </p>
                        <p class="testimoni-name">– Clara Wijaya</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2025 Young Flowers | All rights reserved.</p>
    </footer>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
</body>
</html>
