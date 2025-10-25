<?php
include 'koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM members WHERE id_member = $id";
$result = $koneksi->query($sql);
$data = $result->fetch_assoc();

$karakterDipilih = [];
$relasi = $koneksi->query("SELECT id_karakter FROM member_karakter WHERE id_member = $id");
while ($r = $relasi->fetch_assoc()) {
    $karakterDipilih[] = $r['id_karakter'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Anggota - Sanrio Fanclub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Caprasimo&display=swap" rel="stylesheet">
<style>
body {
  background-image: url('wp11298504-pink-sanrio-desktop-wallpapers.jpg');
  background-size: cover;
  font-family: 'Caprasimo', sans-serif;
}
.navbar { background: linear-gradient(180deg, #ec445e, #f7c2de); }
form {
  background: #fff0f6;
  border-radius: 25px;
  padding: 30px;
  box-shadow: 0px 4px 12px rgba(255, 182, 193, 0.5);
}
.btn {
  background: linear-gradient(90deg, #FFB6C1, #FFD1DC);
  border: none;
  border-radius: 25px;
  color: #fff;
}
.btn:hover { background: linear-gradient(90deg, #FFC1CC, #FFB6C1); }
footer { background: #f16d81; color: white; }
h2 { color: #7d9c36; }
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
  <h2 class="text-center mb-4">🎀 Edit Data Anggota Sanrio Fanclub 🎀</h2>

  <form method="post" action="update.php" class="mx-auto" style="max-width:600px;">
    <input type="hidden" name="id_member" value="<?= $data['id_member']; ?>">

    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_member" class="form-control" value="<?= $data['nama_member']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email_member" class="form-control" value="<?= $data['email_member']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nomor Telepon</label>
      <input type="text" name="telp_member" class="form-control" value="<?= $data['telp_member']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label><br>
      <div class="form-check form-check-inline">
        <input type="radio" class="form-check-input" name="gender_member" value="Laki-laki" <?= $data['gender_member']=='Laki-laki'?'checked':''; ?>>
        <label class="form-check-label">Laki-laki</label>
      </div>
      <div class="form-check form-check-inline">
        <input type="radio" class="form-check-input" name="gender_member" value="Perempuan" <?= $data['gender_member']=='Perempuan'?'checked':''; ?>>
        <label class="form-check-label">Perempuan</label>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Usia</label>
      <input type="text" name="usia_member" class="form-control" value="<?= $data['usia_member']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Karakter Favorit</label><br>
      <?php
      $karakter = $koneksi->query("SELECT * FROM karakter");
      while ($k = $karakter->fetch_assoc()) {
          $checked = in_array($k['id_karakter'], $karakterDipilih) ? 'checked' : '';
          echo "<label><input type='checkbox' name='id_karakter[]' value='{$k['id_karakter']}' $checked> {$k['nama_karakter']}</label><br>";
      }
      ?>
    </div>

    <div class="mb-3">
      <label class="form-label">Tahu fanclub ini dari mana?</label>
      <select class="form-select" name="knowFanclub" required>
        <option <?= $data['knowFanclub']==''?'selected':''; ?>></option>
        <option <?= $data['knowFanclub']=='Media Sosial'?'selected':''; ?>>Media Sosial</option>
        <option <?= $data['knowFanclub']=='Teman'?'selected':''; ?>>Teman</option>
        <option <?= $data['knowFanclub']=='Event'?'selected':''; ?>>Event</option>
        <option <?= $data['knowFanclub']=='Lain-lainnya'?'selected':''; ?>>Lain-lainnya</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Pesan</label>
      <textarea name="pesan_member" class="form-control" rows="3"><?= $data['pesan_member']; ?></textarea>
    </div>

    <button type="submit" name="update" class="btn w-100 mt-3">💖 Update Data</button>
  </form>
</div>

<footer class="text-center p-4 mt-5">
  &copy; 2025 - Made with ♡ by Biyan 💖
</footer>

</body>
</html>
