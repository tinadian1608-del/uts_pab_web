<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Contact - Young Flowers</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT1gRtkHw-nJGJ_1hgbNDNLJ1YiQSaveAaskw&s");
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      margin: 0;
      padding: 0;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.3);
      z-index: -1;
    }

    .navbar {
      background-color: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .navbar a {
      font-weight: 600;
    }

    /* CONTACT SECTION */
    .contact-section {
      padding: 140px 15px 80px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .contact-card {
      background: rgba(255, 255, 255, 0.65);
      backdrop-filter: blur(15px);
      border-radius: 25px;
      padding: 60px 50px;
      box-shadow: 0 10px 35px rgba(0,0,0,0.3);
      max-width: 700px;
      width: 100%;
      text-align: center;
      transition: all 0.4s ease;
    }

    .contact-card:hover {
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.55);
    }

    .contact-card h1 {
      color: #2e7d32;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .contact-card p {
      color: #333;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .btn-custom {
      background-color: #2e7d32;
      color: white;
      border-radius: 30px;
      transition: all 0.3s ease;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-custom:hover {
      background-color: #256428;
      transform: scale(1.03);
    }

    /* Success Alert */
    .alert-custom {
      display: none;
      background: rgba(255,255,255,0.85);
      backdrop-filter: blur(10px);
      border-left: 6px solid #2e7d32;
      color: #2e7d32;
      font-weight: 600;
      border-radius: 12px;
      padding: 15px 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      animation: fadeIn 0.6s ease forwards;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    footer {
      background-color: #2e7d32;
      color: white;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
      font-weight: 500;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
      <a class="navbar-brand text-success fw-bold" href="{{ url('/') }}">🌸 Young Flowers</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Catalog</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link active text-success" href="{{ url('/contact') }}">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTACT SECTION -->
  <section class="contact-section">
    <div class="contact-card">
      <h1>Hubungi Kami 💐</h1>
      <p>Kirim pesan, pertanyaan, atau saran Anda — kami akan segera merespons dengan cinta 🌷</p>

      <!-- Alert sukses -->
      <div id="successAlert" class="alert-custom mt-3 mb-4">
        <i class="fa-solid fa-circle-check me-2"></i> Pesan Anda berhasil dikirim! Terima kasih telah menghubungi kami 💚
      </div>

      <form id="contactForm">
        <div class="mb-3 text-start">
          <label class="fw-semibold">Nama Lengkap</label>
          <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda" required>
        </div>
        <div class="mb-3 text-start">
          <label class="fw-semibold">No Handphone</label>
          <input type="tel" class="form-control" id="phone" placeholder="Masukkan No Handphone Anda" required>
        </div>
        <div class="mb-4 text-start">
          <label class="fw-semibold">Pesan</label>
          <textarea class="form-control" id="message" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
        </div>
        <button type="submit" class="btn btn-custom w-100 py-2" id="submitBtn">
          <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
        </button>
      </form>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 Young Flowers | Kami siap mendengar pesan Anda 🌸</p>
  </footer>

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const form = document.getElementById('contactForm');
    const alertBox = document.getElementById('successAlert');
    const submitBtn = document.getElementById('submitBtn');

    // Nomor WhatsApp kamu
    const WA_NUMBER = "085254439024";

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      const name = document.getElementById('name').value;
      const phone = document.getElementById('phone').value;
      const message = document.getElementById('message').value;

      // Tombol loading
      submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
      submitBtn.disabled = true;

      setTimeout(() => {
        // Tampilkan alert sukses
        alertBox.style.display = 'block';

        // Reset form
        form.reset();

        // Kembalikan tombol
        submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Kirim Pesan';
        submitBtn.disabled = false;

        // Buka WhatsApp otomatis
        const waLink = `https://wa.me/62${WA_NUMBER.substring(1)}?text=Halo%20Young%20Flowers!%0ANama:%20${name}%0ANo:%20${phone}%0APesan:%20${encodeURIComponent(message)}`;
        window.open(waLink, "_blank");

        // Hilangkan alert otomatis setelah 5 detik
        setTimeout(() => {
          alertBox.style.display = 'none';
        }, 5000);
      }, 1500);
    });
  </script>
</body>
</html>
