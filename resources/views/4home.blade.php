<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>APPLY PVT</title>
  <style>
    * {margin: 0; padding: 0; box-sizing: border-box;}
    body {
      font-family: 'Playfair Display', serif;
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
      position: relative;
      padding: 40px;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45); /* overlay lebih gelap */
      z-index: 0;
    }

    main {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
    }

    h1 {
      font-size: 3.5rem;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 20px;
    }

    p {
      font-size: 1.2rem;
      line-height: 1.8;
      max-width: 500px;
      font-family: 'Georgia', serif;
    }

    .btn-container {
      margin-top: 30px;
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    /* Tombol utama lebih kontras */
    a.button-primary {
      background: #00c853;   /* hijau terang */
      color: #fff;
      font-weight: 700;
      padding: 14px 32px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 1rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      transition: 0.3s;
    }
    a.button-primary:hover {
      background: #009624;   /* hijau lebih gelap saat hover */
    }

    /* Tombol link kontras putih */
    a.button-link {
      background: #fff;
      color: #00c853;
      font-weight: 600;
      padding: 12px 28px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 1rem;
      transition: 0.3s;
    }
    a.button-link:hover {
      background: #00c853;
      color: #fff;
    }

    footer {
      position: relative;
      z-index: 1;
      margin-top: 60px;
      font-size: 0.9rem;
      text-align: center;
      color: #eee;
    }

    @media (max-width: 768px) {
      main {
        grid-template-columns: 1fr;
        text-align: center;
      }
      h1 {font-size: 2.4rem;}
      p {margin: 0 auto;}
    }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
  <main>
    <div>
      <h1>Selamat Datang di<br>APPLY PVT</h1>
      <p>
        Kami menyediakan <strong>perlindungan hukum</strong> bagi varietas tanaman Anda yang terbukti 
        <strong>Baru, Unik, Seragam,</strong> dan <strong>Stabil</strong>.<br><br>
        Amankan Hak Kekayaan Intelektual Anda baik sebagai <em>perorangan</em> maupun <em>badan hukum</em>.
      </p>
      <div class="btn-container">
        <a href="#" class="button-primary">Daftar Akun Baru</a>
        <a href="#" class="button-link">Masuk</a>
      </div>
    </div>
  </main>
</body>
</html>
