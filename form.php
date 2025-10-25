<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Join Sanrio Fanclub</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Caprasimo&display=swap" rel="stylesheet">

  <style>
    body {
      background-image: url('wp11298504-pink-sanrio-desktop-wallpapers.jpg');
      background-size: cover;
      background-attachment: fixed;
      font-family: 'Caprasimo', sans-serif;
      color: #444;
      animation: fadeSlideUp 0.8s ease forwards;
      opacity: 0;
      transform: translateY(30px);
    }

    @keyframes fadeSlideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .navbar {
      background: linear-gradient(180deg, #ec445e, #f7c2de);
    }

    h2 {
      color: #7d9c36;
    }

    form {
      border-radius: 25px;
      background: #fff0f6;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(255, 182, 193, 0.5);
      transition: transform 0.4s ease;
    }

    .form-control, .form-select {
      border-radius: 15px;
      border: 2px solid #ffd1dc;
    }


    .checkbox-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 6px 20px;
    }

    .form-check-input:checked {
      background-color: #ff8fb1;
      border-color: #ff8fb1;
      box-shadow: 0 0 8px rgba(255, 182, 193, 0.7);
    }

    .form-check-label {
      color: #555;
    }

    button, .btn {
      background: linear-gradient(90deg, #FFB6C1, #FFD1DC);
      border: none;
      border-radius: 25px;
      color: white;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(255, 182, 193, 0.3);
      font-size: 16px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    button:hover, .btn:hover {
      background: linear-gradient(90deg, #FFC1CC, #FFB6C1);
      transform: scale(1.08);
      box-shadow: 0 6px 15px rgba(255, 182, 193, 0.5);
    }

    button:active, .btn:active {
      transform: scale(0.98);
      box-shadow: 0 3px 8px rgba(255, 182, 193, 0.4);
    }

    footer {
      background: #f16d81;
      color: white;
      font-size: 14px;
      letter-spacing: 0.5px;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg">
    <div class="container-xxl mt-4 mb-3">
      <a class="navbar-brand text-white fw-bold" href="index.php">Sanrio Fanclub</a>
      <div>
        <a class="navbar-brand text-white bi bi-house-door-fill" href="index.php"> Home</a>
        <a class="navbar-brand text-white bi bi-journal-plus" href="form.php"> Form</a>
        <a class="navbar-brand text-white bi bi-table" href="tampil.php"> Data</a>
      </div>
    </div>
  </nav>


  <div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">ꪆৎ Formulir Join Fanclub Sanrio (づ ᴗ _ᴗ)づ♡</h2>

    <form action="input.php" method="post" class="mx-auto" style="max-width: 600px;">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_member" class="form-control" placeholder="Masukan nama kamu" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email_member" class="form-control" placeholder="contohemail@gmail.com" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="telp_member" class="form-control" placeholder="+62..." pattern="^\+?[0-9]{10,13}$" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label><br>
        <div class="form-check form-check-inline">
          <input type="radio" class="form-check-input" name="gender_member" value="Laki-laki">
          <label class="form-check-label">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="radio" class="form-check-input" name="gender_member" value="Perempuan">
          <label class="form-check-label">Perempuan</label>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Usia</label>
        <select name="usia_member" class="form-select">
          <option></option>
          <option>12 tahun</option>
          <option>13 - 18 tahun</option>
          <option>19 - 25 tahun</option>
          <option>26 - 35 tahun</option>
          <option>> 35 tahun</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Karakter Favorit</label>
        <div class="checkbox-grid">
          <?php
          $karakter = $koneksi->query("SELECT * FROM karakter");
          while ($k = $karakter->fetch_assoc()) {
              echo "
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='karakterDipilih[]' value='{$k['id_karakter']}' id='karakter{$k['id_karakter']}'>
                <label class='form-check-label' for='karakter{$k['id_karakter']}'>{$k['nama_karakter']}</label>
              </div>
              ";
          }
          ?>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Tau fanclub ini dari mana?</label>
        <select class="form-select" name="knowFanclub">
          <option></option>
          <option>Media Sosial</option>
          <option>Teman</option>
          <option>Event</option>
          <option>Lain-lainnya</option>
        </select>
      </div>


      <div class="mb-3">
        <label class="form-label">Alasan mau join fanclub?</label>
        <textarea class="form-control" name="pesan_member" rows="3"></textarea>
      </div>

      <button type="submit" name="simpan" class="btn w-100 mt-3">🎀 Submit</button>
    </form>
  </div>

  <footer class="text-center p-4 mt-4">
    &copy; 2025 - Made with ♡ by Biyan
  </footer>
</body>
</html>
