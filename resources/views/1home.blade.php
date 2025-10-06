<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perlindungan Inovasi Pertanian</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

  <style>
    /* --- GENERAL & SCROLL SNAP SETUP --- */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; background-color: #0a1e10; }
    body { 
      font-family: 'Inter', sans-serif; /* Font utama untuk semua teks */
      overflow: hidden; 
      color: #e6f9e6; 
      -webkit-font-smoothing: antialiased; /* Membuat font lebih halus */
      -moz-osx-font-smoothing: grayscale;
    }

    #journey-container { scroll-snap-type: y mandatory; overflow-y: scroll; height: 100vh; }
    .scene { height: 100vh; width: 100vw; scroll-snap-align: start; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 2rem; position: relative; overflow: hidden; }

    /* --- BACKGROUND CANVAS DENGAN GRADASI ANIMASI --- */
    canvas#bgCanvas { 
      position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;
      background: linear-gradient(120deg, #e6f9e6, #ffffff, #dcfce7);
      background-size: 200% 200%;
      animation: gradient-flow 15s ease infinite;
    }
    @keyframes gradient-flow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* --- TIPOGRAFI BARU --- */
    h1, h2, h3, .cta-button {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      letter-spacing: -0.02em;
    }
    .benefit-card h3, .service-card p {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
    }
    p { line-height: 1.7; }

    /* --- STYLING PER BABAK (SCENE) --- */
    #inovasi { 
      /* PERUBAHAN DI SINI: Menggunakan gambar sawah */
      background-image: linear-gradient(120deg, rgba(10, 30, 16, 0.85), rgba(20, 83, 45, 0.85)), url(https://images.pexels.com/photos/3274903/pexels-photo-3274903.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2);
      background-size: cover;
      background-position: center;
      position: relative;
    }

    /* EFEK LAPISAN PADA SECTION 1 */
    #inovasi::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: radial-gradient(ellipse at center, rgba(0,0,0,0.2) 40%, rgba(0,0,0,0.8) 100%);
      z-index: 1;
    }
    #inovasi > * {
      position: relative;
      z-index: 2;
    }
    
    #inovasi h1 { font-size: 3.5rem; color: #fff; text-shadow: 0 4px 20px rgba(0,0,0,0.6); }
    #inovasi p { color: #fff; opacity: 0.9; margin-top: 1rem; text-shadow: 0 2px 10px rgba(0,0,0,0.5); }
    #inovasi .scroll-prompt { position: absolute; bottom: 2rem; font-size: 0.9rem; color: #fff; opacity: 0.7; animation: bounce 2s infinite; }
    @keyframes bounce { 0%, 20%, 50%, 80%, 100% { transform: translateY(0); } 40% { transform: translateY(-10px); } 60% { transform: translateY(-5px); } }

    .scene-title { font-size: 2.5rem; color: #14532d; margin-bottom: 3rem; }
    .card-container { display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap; max-width: 1000px; }

    .benefit-card, .service-card {
      background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(200, 200, 200, 0.4);
      border-radius: 12px; padding: 1.5rem; flex: 1 1 220px; max-width: 280px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07); color: #2e7d32; transition: all .25s ease;
    }
    .benefit-card:hover, .service-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12); }
    .benefit-card .icon { font-size: 2.5rem; }
    .benefit-card h3 { font-size: 1.2rem; color: #14532d; margin: 0.5rem 0; }
    .benefit-card p, .service-card p { font-size: 0.9rem; line-height: 1.6; font-family: 'Inter', sans-serif; font-weight: 400; }
    .service-card { font-size: 1.1rem; }

    #ajukan p { color: #2e7d32; font-size: 1.1rem; max-width: 500px; margin-bottom: 2.5rem; }
    .cta-button {
      background-color: #14532d; color: #fff; padding: 1.2rem 3rem; border-radius: 50px;
      font-size: 1.3rem; text-decoration: none;
      box-shadow: 0 10px 25px rgba(20, 83, 45, 0.4); transition: all .3s ease;
    }
    .cta-button:hover { background-color: #2e7d32; transform: translateY(-5px); box-shadow: 0 12px 30px rgba(20, 83, 45, 0.5); }
    
    #layanan { padding-bottom: 1rem; justify-content: flex-start; padding-top: 8vh; }
    #layanan .footer-content { margin-top: 4rem; color: #14532d; line-height: 1.7; }
    #layanan .copyright { opacity: 0.7; font-size: 0.9rem; margin-top: 2rem; }

    @media (max-width: 768px) {
      html { font-size: 90%; }
      #inovasi h1 { font-size: 2.5rem; }
      .scene-title { font-size: 1.8rem; margin-bottom: 2rem; }
      .card-container { gap: 1rem; }
      .benefit-card, .service-card { flex: 1 1 100%; max-width: 320px; }
      #layanan { padding-top: 6vh; }
    }
  </style>
</head>
<body>
  <canvas id="bgCanvas"></canvas>

  <main id="journey-container">
    <section class="scene" id="inovasi" data-scene="inovasi">
      <h1>Setiap Inovasi Dimulai dari Satu Benih.</h1>
      <p>Pusat Perlindungan Varietas Tanaman & Perizinan Pertanian</p>
      <div class="scroll-prompt">↓</div>
    </section>

    <section class="scene" id="perlindungan" data-scene="perlindungan">
      <h2 class="scene-title">Mengapa Inovasi Anda Perlu Dilindungi?</h2>
      <div class="card-container">
        <div class="benefit-card">
          <div class="icon">⚖️</div><h3>Kepastian Hukum</h3>
          <p>Dapatkan hak eksklusif atas varietas baru yang Anda hasilkan.</p>
        </div>
        <div class="benefit-card">
          <div class="icon">💡</div><h3>Mendorong Inovasi</h3>
          <p>Mendorong investasi dalam riset untuk menciptakan varietas unggul.</p>
        </div>
        <div class="benefit-card">
          <div class="icon">📈</div><h3>Nilai Ekonomi</h3>
          <p>Varietas bersertifikat memiliki daya saing kuat di pasar global.</p>
        </div>
      </div>
    </section>

    <section class="scene" id="ajukan" data-scene="ajukan">
        <h2 class="scene-title">Mulai Proses Perlindungan Varietas Tanaman Anda.</h2>
        <p>Proses kami dirancang untuk menjadi cepat, transparan, dan terpercaya untuk melindungi hasil karya Anda.</p>
        <a href="#" class="cta-button">Ajukan Hak PVT Sekarang</a>
    </section>

    <section class="scene" id="layanan" data-scene="layanan">
      <h2 class="scene-title">Butuh Bantuan Lainnya?</h2>
      <div class="card-container">
        <div class="service-card"><p>🌿<br>Pendaftaran Varietas</p></div>
        <div class="service-card"><p>🌾<br>Pelepasan Varietas</p></div>
        <div class="service-card"><p>🧪<br>Perizinan Pupuk</p></div>
        <div class="service-card"><p>🌍<br>Lisensi Ekspor & Impor</p></div>
      </div>
      <div class="footer-content">
        <p><strong>Hubungi Kami:</strong> Jl. Pertanian No. 1, Jakarta Selatan</p>
        <p>Email: info@pertanian.go.id | Telp: (021) 123-4567</p>
        <p class="copyright">© 2025 Kementerian Pertanian Republik Indonesia</p>
      </div>
    </section>
  </main>

<script>
  const canvas = document.getElementById("bgCanvas");
  const ctx = canvas.getContext("2d");
  let particles = [];
  let mouse = { x: null, y: null, radius: 100 };
  let currentScene = 'inovasi';

  const scenes = document.querySelectorAll('.scene');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) { currentScene = entry.target.dataset.scene; }
    });
  }, { threshold: 0.6 });
  scenes.forEach(scene => observer.observe(scene));
  
  class Particle {
    constructor(x, y) {
      this.x = x || Math.random() * canvas.width;
      this.y = y || Math.random() * canvas.height;
      this.size = Math.random() * 2.5 + 1;
      this.opacity = Math.random() * 0.5 + 0.3;
      this.baseX = this.x; this.baseY = this.y;
      this.density = Math.random() * 40 + 20;
    }

    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = this.color;
      ctx.fill();
    }

    update() {
      let baseColor;
      if (currentScene === 'inovasi') {
        baseColor = `255, 255, 255, ${this.opacity * 0.8}`;
      } else if (currentScene === 'layanan' && Math.random() < 0.1) {
        baseColor = `253, 224, 71, ${this.opacity}`;
      } else {
        baseColor = `76, 175, 80, ${this.opacity * 0.8}`;
      }
      this.color = `rgba(${baseColor})`;

      if (currentScene === 'inovasi') {
        let dx = (canvas.width / 2) - this.x;
        let dy = (canvas.height / 2) - this.y;
        this.x += dx / 20; this.y += dy / 20;
      } else {
        let dx_mouse = mouse.x - this.x;
        let dy_mouse = mouse.y - this.y;
        let distance = Math.sqrt(dx_mouse * dx_mouse + dy_mouse * dy_mouse);

        if (distance < mouse.radius) {
          let force = (mouse.radius - distance) / mouse.radius;
          this.x -= (dx_mouse / distance) * force * this.density;
          this.y -= (dy_mouse / distance) * force * this.density;
        } else {
          if (this.x !== this.baseX) this.x -= (this.x - this.baseX) / 15;
          if (this.y !== this.baseY) this.y -= (this.y - this.baseY) / 15;
        }
      }
      this.draw();
    }
  }

  function initParticles() {
    particles = [];
    let count = (window.innerWidth * window.innerHeight) / 12000;
    if (count > 120) count = 120;
    for (let i = 0; i < count; i++) particles.push(new Particle());
  }

  function connectParticles() {
    if (currentScene === 'inovasi') return;
    const connectDistance = 110;
    for (let a = 0; a < particles.length; a++) {
      for (let b = a; b < particles.length; b++) {
        let distance = Math.sqrt(Math.pow(particles[a].x - particles[b].x, 2) + Math.pow(particles[a].y - particles[b].y, 2));
        if (distance < connectDistance) {
          const opacity = 1 - (distance / connectDistance);
          const color = (currentScene === 'layanan' || currentScene === 'ajukan') && Math.random() < 0.2 ? `rgba(253, 224, 71, ${opacity * 0.5})` : `rgba(76, 175, 80, ${opacity * 0.5})`;
          ctx.strokeStyle = color;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(particles[a].x, particles[a].y);
          ctx.lineTo(particles[b].x, particles[b].y);
          ctx.stroke();
        }
      }
    }
  }

  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => p.update());
    connectParticles();
    requestAnimationFrame(animate);
  }

  function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    initParticles();
  }
  window.addEventListener("resize", resizeCanvas);
  window.addEventListener("mousemove", e => { mouse.x = e.x; mouse.y = e.y; });
  window.addEventListener("touchmove", e => { mouse.x = e.touches[0].clientX; mouse.y = e.touches[0].clientY; });
  
  resizeCanvas();
  animate();
</script>
</body>
</html>