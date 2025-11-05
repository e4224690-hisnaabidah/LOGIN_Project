<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda | Buahé</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #A7E3E5, #FFF5B8);
  font-family: 'Poppins', sans-serif;
  color: #2c3e50;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

/* Navbar */
.navbar {
  background-color: #A7E3E5;
}
.navbar-brand {
  font-weight: 700;
  color: #2c3e50 !important;
}

/* Tombol Login di bawah gambar */
.btn-login {
  background-color: #FDE789;
  color: #2c3e50;
  font-weight: 600;
  border: none;
  border-radius: 10px;
  padding: 10px 25px;
  transition: 0.3s;
}
.btn-login:hover {
  background-color: #fce06a;
  color: #1a1a1a;
}

/* Gambar utama */
img {
  margin-top: 30px;
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
}

/* Footer */
footer {
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: #2c3e50;
      background-color: rgba(255, 255, 255, 0.4);
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('beranda') }}"> 🍎 Buahé</a>
  </div>
</nav>

<!-- Konten Tengah -->
<div class="container text-center mt-5 mb-5">
  <h1 class="fw-bold">Selamat Datang di Buahé</h1>
  <p class="lead text-dark">Nikmati kesegaran buah pilihan terbaik langsung dari kebun kami 🍎🍊🍇</p>
  <img src="https://cdn-icons-png.flaticon.com/512/415/415733.png" width="200" alt="Fruit Icon">
  <div class="mt-4">
    <a href="{{ route('login') }}" class="btn btn-login">Masuk ke Buahé</a>
  </div>
</div>

<!-- Footer -->
<footer>
  © 2025 Buahé – Kesegaran Buah Asli Nusantara 🍓
</footer>

</body>
</html>
