<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; 

    $sql1 = "DELETE FROM member_karakter WHERE id_member = $id";
    $sql2 = "DELETE FROM members WHERE id_member = $id";

    if ($koneksi->query($sql1) === TRUE && $koneksi->query($sql2) === TRUE) {
        echo "<script>
                alert('Data member berhasil dihapus');
                window.location.href='tampil.php';
              </script>";
    } else {
        echo "Error: " . $koneksi->error;
        echo "<br><a href='tampil.php'>Kembali ke Data Member</a>";
    }

} else {
    echo "<script>
            alert('ID tidak ditemukan! Pastikan URL berisi parameter id.');
            window.location.href='tampil.php';
          </script>";
}

$koneksi->close();
?>
