<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk Buah | Buahé</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #A7E3E5, #FFF5B8);
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .navbar {
      background-color: #A7E3E5;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand {
      font-weight: 700;
      color: #2c3e50 !important;
    }
    h2 {
      color: #2c3e50;
    }
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      background-color: rgba(255,255,255,0.9);
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }
    .card img {
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      height: 200px;
      width: 100%;
      object-fit: cover;
    }
    .btn-beli {
      background-color: #FDE789;
      color: #2c3e50;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      transition: all 0.3s ease;
    }
    .btn-beli:hover {
      background-color: #fce06a;
      color: #1a1a1a;
      transform: scale(1.05);
    }
    .container {
      flex: 1;
    }
    footer {
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: #2c3e50;
      background-color: rgba(255, 255, 255, 0.4);
      margin-top: 40px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}"> 🍎 Buahé</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-dark">Logout</a>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
  <h2 class="text-center mb-4 fw-bold text-dark"> Pilihan Buah Segar Kami </h2>
  <div class="row justify-content-center g-4">

    <!-- 1 -->
    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/anggurmmerah..jpeg') }}" alt="Anggur Merah">
        <div class="card-body text-center">
          <h5 class="card-title">Anggur Merah Segar</h5>
          <p class="text-muted">Rp 45.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 4]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <!-- 2 -->
    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/kiwizesperi.jpeg') }}" alt="Kiwi Hijau">
        <div class="card-body text-center">
          <h5 class="card-title">Kiwi Hijau Zespri</h5>
          <p class="text-muted">Rp 60.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 10]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <!-- 3 -->
    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/stroberybandung.jpeg') }}" alt="Stroberi Bandung">
        <div class="card-body text-center">
          <h5 class="card-title">Stroberi Bandung</h5>
          <p class="text-muted">Rp 50.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 9]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <!-- 4 -->
    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/apelfuji.jpeg') }}" alt="Apel Fuji">
        <div class="card-body text-center">
          <h5 class="card-title">Apel Fuji</h5>
          <p class="text-muted">Rp 40.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 1]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/jerukmedan.jpeg') }}" alt="Jeruk Medan">
        <div class="card-body text-center">
          <h5 class="card-title">Jeruk Medan</h5>
          <p class="text-muted">Rp 35.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 2]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/semangkamerah.jpeg') }}" alt="Semangka Merah">
        <div class="card-body text-center">
          <h5 class="card-title">Semangka Merah</h5>
          <p class="text-muted">Rp 25.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 5]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/pisangcavendis..jpeg') }}" alt="Pisang Cavendish">
        <div class="card-body text-center">
          <h5 class="card-title">Pisang Cavendish</h5>
          <p class="text-muted">Rp 30.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 3]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/manggaharummanis.jpeg') }}" alt="Mangga Harum Manis">
        <div class="card-body text-center">
          <h5 class="card-title">Mangga Harum Manis</h5>
          <p class="text-muted">Rp 35.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 6]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/pepayacalifornia.jpeg') }}" alt="Pepaya California">
        <div class="card-body text-center">
          <h5 class="card-title">Pepaya California</h5>
          <p class="text-muted">Rp 28.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 7]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card">
        <img src="{{ asset('images/melonhijau.jpeg') }}" alt="Melon Hijau">
        <div class="card-body text-center">
          <h5 class="card-title">Melon Hijau</h5>
          <p class="text-muted">Rp 32.000 / kg</p>
          <a href="{{ route('produk.detail', ['id' => 8]) }}" class="btn btn-beli">Beli</a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<footer>
  © 2025 Buahé – Kesegaran Buah Asli Nusantara 🍓
</footer>

</body>
</html>
