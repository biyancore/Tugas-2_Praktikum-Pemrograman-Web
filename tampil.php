<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Anggota - Sanrio Fanclub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Caprasimo&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
body {
  background-image: url('wp11298504-pink-sanrio-desktop-wallpapers.jpg');
  background-size: cover;
  background-repeat: no-repeat;
  font-family: 'Caprasimo', sans-serif;
  color: #444;
}
.navbar { background: linear-gradient(180deg, #ec445e, #f7c2de); }
h2 { color: #7d9c36; }
.table-container {
  background: #fff;
  border-radius: 20px;
  padding: 25px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.table thead { background: #ffb6c1; color: #fff; }
.btn {
  background: linear-gradient(90deg, #FFB6C1, #FFD1DC);
  border: none;
  border-radius: 25px;
  color: #fff;
}
.btn:hover { background: linear-gradient(90deg, #FFC1CC, #FFB6C1); }
footer { background: #f16d81; color: white; }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-xxl mt-4 mb-3">
    <a class="navbar-brand text-white" href="home.php">Sanrio Fanclub</a>
    <div>
      <a class="navbar-brand text-white bi bi-house-door-fill" href="index.php"> Home</a>
      <a class="navbar-brand text-white bi bi-journal-plus" href="form.php"> Form</a>
      <a class="navbar-brand text-white bi bi-table" href="tampil.php"> Data</a>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
  <h2 class="text-center mb-4">˖°⋆｡♡ Data Anggota Sanrio Fanclub ♡｡⋆°˖</h2>

<?php
if (isset($_GET['msg'])) {
    $pesan = [
        'terbuat' => 'ditambahkan',
        'updated' => 'diperbarui',
        'deleted' => 'dihapus'
    ];
    echo "<div class='alert alert-success text-center'>
            Data berhasil " . ($pesan[$_GET['msg']] ?? 'diproses') . " 💕
          </div>";
}
?>

  <div class="table-container">
    <a href="form.php" class="btn mb-3">+ Tambah Anggota</a>

    <table class="table table-bordered table-striped align-middle text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Telepon</th>
          <th>Gender</th>
          <th>Usia</th>
          <th>Karakter Favorit</th>
          <th>Pesan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $sql = "
        SELECT m.*, GROUP_CONCAT(k.nama_karakter SEPARATOR ', ') AS karakter_favorit
        FROM members m
        LEFT JOIN member_karakter mk ON m.id_member = mk.id_member
        LEFT JOIN karakter k ON mk.id_karakter = k.id_karakter
        GROUP BY m.id_member
        ORDER BY m.id_member DESC
      ";

      $result = $koneksi->query($sql);
      $no = 1;
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>".$no++."</td>";
              echo "<td>".$row['nama_member']."</td>";
              echo "<td>".$row['email_member']."</td>";
              echo "<td>".$row['telp_member']."</td>";
              echo "<td>".$row['gender_member']."</td>";
              echo "<td>".$row['usia_member']."</td>";
              echo "<td>".$row['karakter_favorit']."</td>";
              echo "<td>".$row['pesan_member']."</td>";
              echo "<td>
                      <a href='edit.php?id=".$row['id_member']."' class='btn btn-warning btn-sm text-white'>
                        <i class='bi bi-pencil-square'></i> Edit
                      </a>
                      <a href='hapus.php?id=".$row['id_member']."' class='btn btn-danger btn-sm text-white' onclick=\"return confirm('Yakin hapus data ini?')\">
                        <i class='bi bi-trash3'></i> Hapus
                      </a>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='9'>Belum ada data anggota 😿</td></tr>";
      }
      ?>
      </tbody>
    </table>
  </div>
</div>

<footer class="text-center p-4 mt-5">
  &copy; 2025 - Made with ♡ by Biyan 💖
</footer>

</body>
</html>
