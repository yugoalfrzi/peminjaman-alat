<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIPINJAM | Peminjaman Alat Modern</title>
  <!-- Google Fonts + Font Awesome (ikon) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', system-ui, sans-serif;
      background: #f8fafc;
      color: #1e293b;
      line-height: 1.5;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.25rem 0;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 800;
      background: linear-gradient(135deg, #1e40af, #3b82f6);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.02em;
    }

    .btn-login {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: transparent;
      border: 1.5px solid #cbd5e1;
      padding: 0.5rem 1.8rem;
      border-radius: 2rem;
      font-weight: 600;
      color: #1e40af;
      text-decoration: none;
      transition: all 0.2s ease;
      font-size: 0.9rem;
    }

    .btn-login:hover {
      background: #eef2ff;
      border-color: #3b82f6;
      transform: translateY(-2px);
    }

    .hero {
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
      border-radius: 0 0 2rem 2rem;
      padding: 4rem 0 5rem;
      margin-bottom: 3rem;
      text-align: center;
    }

    .hero h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 1rem;
      letter-spacing: -0.02em;
    }

    .hero p {
      font-size: 1.1rem;
      color: #334155;
      max-width: 620px;
      margin: 0 auto 1.8rem;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      background: #2563eb;
      padding: 0.75rem 2rem;
      border-radius: 2rem;
      font-weight: 600;
      font-size: 1rem;
      color: white;
      text-decoration: none;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(37,99,235,0.25);
    }

    .btn-primary:hover {
      background: #1d4ed8;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(37,99,235,0.3);
    }

    .features {
      display: flex;
      flex-wrap: wrap;
      gap: 1.8rem;
      justify-content: center;
      margin: 3rem 0 2rem;
    }

    .card {
      background: #ffffff;
      border-radius: 1.5rem;
      padding: 2rem 1.5rem;
      flex: 1;
      min-width: 240px;
      text-align: center;
      transition: all 0.25s ease;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }

    .card:hover {
      transform: translateY(-6px);
      border-color: #cbd5e1;
      box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1);
    }

    .icon-bg {
      background: #eef2ff;
      width: 72px;
      height: 72px;
      border-radius: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.2rem;
      font-size: 2rem;
      color: #2563eb;
    }

    .card h3 {
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      color: #0f172a;
    }

    .card p {
      color: #475569;
      font-size: 0.9rem;
      line-height: 1.5;
    }

    .info-strip {
      display: flex;
      justify-content: center;
      gap: 2rem;
      flex-wrap: wrap;
      margin: 2rem 0 1rem;
      padding: 1rem 0;
      border-top: 1px solid #e2e8f0;
      border-bottom: 1px solid #e2e8f0;
    }

    .info-item {
      font-size: 0.85rem;
      color: #334155;
      font-weight: 500;
    }

    .info-item i {
      margin-right: 0.5rem;
      color: #3b82f6;
    }

    /* footer */
    footer {
      margin-top: 4rem;
      background: #f1f5f9;
      padding: 1.8rem 0;
      text-align: center;
      color: #475569;
      font-size: 0.8rem;
      border-radius: 2rem 2rem 0 0;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      .hero p {
        font-size: 1rem;
      }
      .card h3 {
        font-size: 1.2rem;
      }
      .navbar {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <nav class="navbar">
    <div class="logo">SIPINJAM</div>
    <a href="{{ route('login') }}" class="btn-login"><i class="fas fa-arrow-right-to-bracket"></i> Login</a>
  </nav>
</div>

<section class="hero">
  <div class="container">
    <h1>Peminjaman Alat <br> Lebih Cepat & Transparan</h1>
    <p>Kelola peminjaman alat laboratorium dan bengkel sekolah secara digital. Mudah, terintegrasi, dan real-time.</p>
    <a href="{{ route('login') }}" class="btn-primary"><i class="fas fa-calendar-check"></i> Mulai Sekarang</a>
  </div>
</section>

<div class="container">
  <div class="features">
    <div class="card">
      <div class="icon-bg"><i class="fas fa-magnifying-glass"></i></div>
      <h3>Cari Alat</h3>
      <p>Cek stok dan ketersediaan alat secara instan tanpa harus ke gudang.</p>
    </div>
    <div class="card">
      <div class="icon-bg"><i class="fas fa-pen-ruler"></i></div>
      <h3>Ajukan Pinjaman</h3>
      <p>Proses pengajuan online, persetujuan petugas dalam hitungan jam.</p>
    </div>
    <div class="card">
      <div class="icon-bg"><i class="fas fa-rotate-left"></i></div>
      <h3>Pengembalian</h3>
      <p>Pantau jadwal kembali, denda otomatis, dan riwayat lengkap.</p>
    </div>
  </div>

  <div class="info-strip">
    <span class="info-item"><i class="fas fa-charging-station"></i> Stok real-time</span>
    <span class="info-item"><i class="fas fa-bolt"></i> Persetujuan cepat</span>
    <span class="info-item"><i class="fas fa-chart-line"></i> Laporan bulanan</span>
  </div>
</div>

<footer>
  <div class="container">
    <p>&copy; {{ date('Y') }} SIPINJAM — Sistem Peminjaman Alat Laboratorium & Bengkel Sekolah</p>
  </div>
</footer>

</body>
</html>