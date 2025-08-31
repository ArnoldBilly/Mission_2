<?php
    include "koneksi-db.php";
    $nim = $_GET['nim'];
    $koneksi->query("DELETE FROM biodata WHERE nim=$nim");
?>

<!DOCTYPE html>
<html lang="id">
<head>
</head>
<body>
    <h1>Delete Biodata Berhasil!!</h1>
    <h4><a href="tampilbiodata.php">Lihat Tabel Biodata</a></h4>
</body>
</html>