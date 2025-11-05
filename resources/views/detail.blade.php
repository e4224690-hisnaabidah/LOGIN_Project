<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Produk | Buahé</title>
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

    h2, h4, p {
      color: #2c3e50;
    }

    .container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .row {
      max-width: 950px;
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    img {
      width: 100% !important;
      height: 300px !important;
      object-fit: cover !important;
      border-radius: 15px !important;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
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

    .btn-outline-secondary {
      border-color: #2c3e50;
      color: #2c3e50;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
      background-color: #2c3e50;
      color: white;
      transform: scale(1.05);
    }

    .modal-content {
      border-radius: 20px;
    }

    .modal-header {
      background-color: #A7E3E5;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }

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
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}"> 🍎 Buahé</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-dark">Logout</a>
    </div>
  </div>
</nav>

<!-- Konten Detail Produk -->
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-5 mb-4 mb-md-0">
      <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid detail-gambar">
    </div>
    <div class="col-md-7 text-center text-md-start">
      <h2 class="fw-bold mb-3">{{ $detail['nama'] }}</h2>
      <h4 class="fw-bold text-dark mb-3">{{ $detail['harga'] }}</h4>
      <p class="mb-4">{{ $detail['deskripsi'] }}</p>
      <div class="mt-4">
        <button class="btn btn-beli me-2" data-bs-toggle="modal" data-bs-target="#confirmModal">🛒 Beli Sekarang</button>
        <a href="{{ route('produk') }}" class="btn btn-outline-secondary">← Kembali ke Produk</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Pembelian -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Pembelian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center">
        <p>Apakah Anda yakin ingin membeli <b>{{ $detail['nama'] }}</b> dengan harga 
        <b>{{ $detail['harga'] }}</b>?</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-beli" id="confirmBuy">Ya, Beli</button>
      </div>
    </div>
  </div>
</div>

<footer>
  © 2025 Buahé – Kesegaran Buah Asli Nusantara 🍓
</footer>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('confirmBuy').addEventListener('click', function() {
  alert('Terima kasih telah membeli {{ $detail['nama'] }}!');
  const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
  modal.hide();
});
</script>

</body>
</html>
