<?php
    include "koneksi-db.php";
    $nim=$_POST["nim"];
    $namalengkap=$_POST["nama_lengkap"];
    $jeniskelamin=$_POST["jenis_kelamin"];
    $tanggallahir=$_POST["tanggal_lahir"];

    mysqli_query($koneksi, "INSERT INTO biodata VALUES ('$nim', '$namalengkap', '$jeniskelamin', '$tanggallahir')");
?>

<!DOCTYPE html>
<html lang="id">
<head>
</head>
<body>
    <h1>Input Biodata Berhasil!!</h1>
    <h4><a href="tampilbiodata.php">Lihat Tabel Biodata</a></h4>
</body>
</html>