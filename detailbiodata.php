<?php
// detail.php
include "koneksi-db.php";
$nim = $_GET['nim'];  // ambil id dari link
$result = $koneksi->query("SELECT * FROM biodata WHERE nim=$nim");
$data = $result->fetch_assoc();

echo "<h2>Detail Data</h2>";
echo "NIM               : ".$data['nim']."<br>";
echo "Nama Lengkap      : ".$data['nama_lengkap']."<br>";
echo "Jenis Kelamin     : ".$data['jenis_kelamin']."<br>";
echo "Tanggal Lahir     : ".$data['tanggal_lahir']."<br>";

echo "<br><a href='tampilbiodata.php'>Kembali</a>";

?>