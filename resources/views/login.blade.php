<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Buahé</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #A7E3E5 30%, #FFF5B8 100%);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
      overflow: hidden;
    }

    /* ===== KARTU LOGIN ===== */
    .card-login {
      background: #ffffffcc;
      backdrop-filter: blur(10px);
      border: none;
      border-radius: 24px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 420px;
      overflow: hidden;
      animation: fadeIn 1s ease;
    }

    .card-header {
      background: linear-gradient(135deg, #A7E3E5, #FDE789);
      color: #2c3e50;
      text-align: center;
      padding: 2rem 1rem 1.5rem;
    }

    .card-header img {
      width: 90px;
      filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
      animation: float 3s ease-in-out infinite;
    }

    .card-header h4 {
      margin-top: 15px;
      font-weight: 700;
      font-size: 1.3rem;
      color: #2c3e50;
    }

    /* ===== ISI FORM ===== */
    .card-body {
      padding: 1.8rem;
    }

    label {
      font-weight: 500;
      color: #2c3e50;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      transition: 0.3s;
    }

    .form-control:focus {
      border-color: #FDE789;
      box-shadow: 0 0 6px rgba(253, 231, 137, 0.6);
    }

    .btn-login {
      background-color: #FDE789;
      color: #2c3e50;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      padding: 10px;
      transition: 0.3s;
    }

    .btn-login:hover {
      background-color: #fce06a;
      transform: translateY(-2px);
    }

    .card-footer {
      background: #fdfdfd;
      border-top: none;
      font-size: 0.9rem;
      color: #555;
      padding: 0.8rem;
    }

    /* ===== FOOTER ===== */
    footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      text-align: center;
      padding: 10px 0;
      font-size: 14px;
      color: #2c3e50;
      background-color: rgba(255, 255, 255, 0.4);
      box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
    }

    /* ===== ANIMASI ===== */
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Kartu Login -->
  <div class="card-login text-center">
    <div class="card-header">
      <img src="https://cdn-icons-png.flaticon.com/512/415/415733.png" alt="Fruit Icon">
      <h4>Selamat Datang di <span class="text-dark">Buahé</span></h4>
    </div>
    <div class="card-body text-start">
      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-login">Masuk Sekarang</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center">
      <small>Gunakan <b>admin</b> / <b>12345</b> untuk login demo</small>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    © 2025 Buahé – Kesegaran Buah Asli Nusantara 🍓
  </footer>

</body>
</html>
