<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>APPLY PVT</title>
  <style>
    * {margin: 0; padding: 0; box-sizing: border-box;}
    body {
      font-family: 'Helvetica Neue', Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: row;
    }

    /* Bagian kiri - visual */
    .visual {
      flex: 1;
      background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80')
        no-repeat center center/cover;
    }

    /* Bagian kanan - teks */
    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px;
      background: #f9f9f9;
    }

    h1 {
      font-size: 2.5rem;
      color: #2e7d32;
      margin-bottom: 20px;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.7;
      color: #444;
      margin-bottom: 40px;
      max-width: 500px;
    }

    .btn-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    a.button {
      background: #2e7d32;
      color: #fff;
      padding: 12px 28px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s ease;
    }

    a.button:hover {
      background: #388e3c;
      transform: translateY(-2px);
    }

    footer {
      margin-top: 60px;
      font-size: 0.85rem;
      color: #777;
    }

    /* Responsif */
    @media (max-width: 900px) {
      body {
        flex-direction: column;
      }
      .visual {
        height: 300px;
      }
      .content {
        padding: 40px 20px;
        text-align: center;
        align-items: center;
      }
      p {max-width: 100%;}
    }
  </style>
</head>
<body>
  <div class="visual"></div>

  <div class="content">
    <h1>Selamat Datang di APPLY PVT</h1>
    <p>
      Kami menyediakan <strong>perlindungan hukum</strong> bagi varietas tanaman Anda yang terbukti 
      <strong>Baru, Unik, Seragam,</strong> dan <strong>Stabil</strong>.<br><br>
      Amankan Hak Kekayaan Intelektual Anda baik sebagai <em>perorangan</em> maupun <em>badan hukum</em>.
    </p>
    <div class="btn-container">
      <a href="#" class="button">Daftar Akun Baru</a>
      <a href="#" class="button">Masuk</a>
    </div>
    <footer>
      &copy; 2025 APPLY PVT. Semua Hak Dilindungi.
    </footer>
  </div>
</body>
</html>
