<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $id = $_POST['id_member'];
    $nama = $_POST['nama_member'];
    $email = $_POST['email_member'];
    $telp = $_POST['telp_member'];
    $gender = $_POST['gender_member'];
    $usia = $_POST['usia_member'];
    $knowFanclub = $_POST['knowFanclub'];
    $pesan = $_POST['pesan_member'];
    $karakterIDs = $_POST['id_karakter'] ?? [];

    $sql = "UPDATE members SET 
                nama_member='$nama', 
                email_member='$email', 
                telp_member='$telp', 
                gender_member='$gender', 
                usia_member='$usia', 
                knowFanclub='$knowFanclub', 
                pesan_member='$pesan'
            WHERE id_member=$id";

    if ($koneksi->query($sql) === TRUE) {
        $koneksi->query("DELETE FROM member_karakter WHERE id_member=$id");

        foreach ($karakterIDs as $id_karakter) {
            $koneksi->query("INSERT INTO member_karakter (id_member, id_karakter) VALUES ('$id', '$id_karakter')");
        }

        echo "<script>
                alert('Data member berhasil diperbarui!');
                window.location.href='tampil.php';
              </script>";
    } else {
        echo "<script>
                alert('Terjadi kesalahan: " . addslashes($koneksi->error) . "');
                window.location.href='tampil.php';
              </script>";
    }

    $koneksi->close();
}
?>
