<?php
    include "koneksi-db.php";
    $nim = $_POST['nim'];
    $nama = $_POST['nama_lengkap'];
    $jeniskelamin  = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];

    $sql = "UPDATE biodata SET nama_lengkap='$nama', jenis_kelamin='$jeniskelamin', tanggal_lahir='$tanggal_lahir' WHERE nim=$nim";
    $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
</head>
<body>
    <h1>Update Biodata Berhasil!!</h1>
    <h4><a href="tampilbiodata.php">Lihat Tabel Biodata</a></h4>
</body>
</html>