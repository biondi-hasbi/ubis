<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>APPLY PVT - Perlindungan Varietas Tanaman</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

  <style>
    /* --- GENERAL SETUP --- */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Lato', sans-serif;
      background-color: #fdfcfb; /* Latar belakang putih gading yang lembut */
      color: #2a3d34; /* Warna teks hijau keabuan */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow: hidden;
    }

    /* --- TATA LETAK UTAMA --- */
    .container {
      width: 100%;
      max-width: 1100px;
      padding: 2rem;
      position: relative;
    }
    
    .content-wrapper {
        max-width: 550px; /* Batasi lebar konten agar nyaman dibaca */
        animation: slideUp 1s ease-out;
    }

    /* --- TIPOGRAFI & KONTEN --- */
    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3.5rem;
      font-weight: 700;
      color: #1c2b23;
      line-height: 1.2;
      margin-bottom: 1.5rem;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 2.5rem;
    }
    
    p strong {
        color: #34a853; /* Aksen hijau cerah */
        font-weight: 700;
    }

    .button-group {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .btn {
      text-decoration: none;
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      transition: all 0.3s ease;
      display: inline-block;
      padding: 0.8rem 2rem;
      border-radius: 8px;
    }

    .btn-primary {
      background-color: #34a853;
      color: #ffffff;
      box-shadow: 0 5px 20px rgba(52, 168, 83, 0.3);
    }
    .btn-primary:hover {
      background-color: #2c8c45;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(52, 168, 83, 0.4);
    }

    .btn-secondary {
      color: #34a853;
      font-weight: 700;
      position: relative;
      padding: 0.5rem 0;
      border-radius: 0;
    }
    .btn-secondary::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: #34a853;
        transform: scaleX(1);
        transform-origin: bottom right;
        transition: transform 0.3s ease-out;
    }
    .btn-secondary:hover::after {
        transform: scaleX(0);
        transform-origin: bottom left;
    }


    /* --- VISUAL TANAMAN --- */
    .plant-image {
        position: absolute;
        right: 0;
        bottom: -5vh;
        width: 450px;
        z-index: -1;
        filter: drop-shadow(0 10px 30px rgba(0,0,0,0.1));
        animation: fadeIn 1.5s ease-out;
    }

    /* --- ANIMASI --- */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }


    /* --- RESPONSIVE DESIGN --- */
    @media (max-width: 900px) {
      .container {
        text-align: center;
      }
      .content-wrapper {
        max-width: 100%;
      }
      .button-group {
        justify-content: center;
      }
      .plant-image {
        display: none; /* Sembunyikan gambar pada layar kecil agar tidak menutupi teks */
      }
      h1 {
        font-size: 2.8rem;
      }
    }

  </style>
</head>
<body>
  
  <main class="container">
    <div class="content-wrapper">
      <h1>Lindungi Mahakarya Alam Anda.</h1>
      <p>
        Selamat datang di APPLY PVT. Kami menyediakan perlindungan hukum bagi varietas tanaman Anda yang terbukti <strong>Baru, Unik, Seragam, dan Stabil</strong>. Amankan Hak Kekayaan Intelektual Anda sebagai perorangan maupun badan hukum.
      </p>
      <div class="button-group">
        <a href="#" class="btn btn-primary">Daftar Akun Baru</a>
        <a href="#" class="btn btn-secondary">Masuk</a>
      </div>
    </div>
    
    <img src="https://static.vecteezy.com/system/resources/previews/028/222/588/original/potted-plant-monstera-leaf-cutout-png.png" alt="Ilustrasi Tanaman Monstera" class="plant-image">
  </main>

</body>
</html>