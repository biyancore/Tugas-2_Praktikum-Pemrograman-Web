<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_member'];
    $email = $_POST['email_member'];
    $telp = $_POST['telp_member'];
    $gender = $_POST['gender_member'];
    $usia = $_POST['usia_member'];
    $know = $_POST['knowFanclub'];
    $pesan = $_POST['pesan_member'];
    $karakterIDs = $_POST['karakterDipilih'] ?? [];

    $sql = "INSERT INTO members (nama_member, email_member, telp_member, gender_member, usia_member, knowFanclub, pesan_member)
            VALUES ('$nama', '$email', '$telp', '$gender', '$usia', '$know', '$pesan')";

    if ($koneksi->query($sql) === TRUE) {
        $id_member = $koneksi->insert_id;


        foreach ($karakterIDs as $id_karakter) {
            $koneksi->query("INSERT INTO member_karakter (id_member, id_karakter) VALUES ('$id_member', '$id_karakter')");
        }

        echo "<script>
                alert('Data member berhasil disimpan!');
                window.location.href='tampil.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
        echo "<br><a href='form.php'>Kembali ke Form</a>";
    }

    $koneksi->close();
}
?>
