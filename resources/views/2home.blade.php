<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>APPLY PVT - Lindungi Mahakarya Alam Anda</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600&family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

  <style>
    /* --- GENERAL SETUP --- */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f0fdf4; /* Fallback background */
      color: #14532d; /* Warna teks utama hijau tua */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* --- BACKGROUND FOTO DAUN --- */
    .background-image {
      position: fixed;
      top: -10px; left: -10px; /* Sedikit lebih besar untuk efek gerak */
      width: calc(100% + 20px);
      height: calc(100% + 20px);
      background-image: url('https://images.pexels.com/photos/1445416/pexels-photo-1445416.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2');
      background-size: cover;
      background-position: center;
      z-index: -1;
      filter: blur(3px) brightness(1.1); /* Sedikit blur dan lebih cerah */
      transition: transform 0.3s ease-out;
    }

    /* --- KARTU KONTEN UTAMA --- */
    .content-card {
      position: relative;
      text-align: left;
      padding: 3rem;
      max-width: 650px;
      width: 90%;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      border: 1px solid rgba(255, 255, 255, 0.5);
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* --- TIPOGRAFI & KONTEN --- */
    h1 {
      font-family: 'Lora', serif;
      font-size: 2.8rem;
      color: #166534;
      line-height: 1.2;
      margin-bottom: 0.75rem;
    }

    h2 {
      font-family: 'Inter', sans-serif;
      font-size: 1.1rem;
      font-weight: 500;
      color: #15803d;
      margin-bottom: 2rem;
    }

    p {
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 2.5rem;
      max-width: 500px;
    }
    
    p strong {
      color: #166534;
      font-weight: 700;
    }

    .button-group {
      display: flex;
      gap: 1rem;
    }

    .btn {
      text-decoration: none;
      font-family: 'Inter', sans-serif;
      padding: 0.8rem 1.75rem;
      border-radius: 12px;
      font-weight: 700;
      transition: all 0.2s ease;
      border: 2px solid transparent;
      display: inline-block;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .btn-primary {
      background-color: #22c55e; /* Hijau cerah */
      color: #ffffff;
    }
    .btn-primary:hover {
      background-color: #16a34a;
      transform: translateY(-3px);
      box-shadow: 0 7px 20px rgba(34, 197, 94, 0.3);
    }

    .btn-secondary {
      background-color: transparent;
      color: #16a34a;
      border-color: #a7f3d0;
    }
    .btn-secondary:hover {
      background-color: #dcfce7;
      border-color: #22c55e;
    }
    
    /* --- RESPONSIVE DESIGN --- */
    @media (max-width: 768px) {
      .content-card {
          padding: 2rem;
          margin-top: 2rem;
          margin-bottom: 2rem;
      }
      h1 { font-size: 2.2rem; }
      h2 { font-size: 1rem; }
      p { font-size: 0.95rem; }
      .button-group { flex-direction: column; }
    }
  </style>
</head>
<body>
  
  <div class="background-image"></div>

  <main>
    <div class="content-card">
      <h1>Lindungi Mahakarya Alam Anda.</h1>
      <h2>Selamat datang di Aplikasi Layanan Permohonan Hak Perlindungan Varietas Tanaman (APPLY PVT).</h2>
      <p>
        Perlindungan Varietas Tanaman (PVT) adalah perlindungan hukum bagi varietas yang terbukti <strong>Baru, Unik, Seragam, dan Stabil</strong>. Sebagai Hak Kekayaan Intelektual, Hak PVT dapat dimiliki oleh perorangan maupun badan hukum.
      </p>
      <div class="button-group">
        <a href="#" class="btn btn-secondary">Masuk</a>
        <a href="#" class="btn btn-primary">Daftar Akun Baru</a>
      </div>
    </div>
  </main>

<script>
    // Script sederhana untuk efek gerak pada background saat mouse bergerak
    const bg = document.querySelector('.background-image');
    window.addEventListener('mousemove', function(e) {
        // Hitung posisi mouse dari tengah layar (-1 sampai 1)
        const x = (e.clientX - window.innerWidth / 2) / (window.innerWidth / 2);
        const y = (e.clientY - window.innerHeight / 2) / (window.innerHeight / 2);

        // Gerakkan background sedikit berlawanan arah dengan mouse
        // Angka 5 menentukan seberapa jauh background akan bergerak
        bg.style.transform = `translateX(${-x * 5}px) translateY(${-y * 5}px)`;
    });
</script>

</body>
</html>