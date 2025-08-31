<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Biodata</title>
</head>
<body>
    <?php
    include "koneksi-db.php";
    $nim = $_GET['nim'];
    $result = $koneksi->query("SELECT * FROM biodata WHERE nim='$nim'");
    $data = $result->fetch_assoc();
    ?>
    <form action="updatebiodata.php" method="POST">
        <input type="hidden" name="nim" value="<?= $data['nim'] ?>">
        Nama: <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>"><br>
        Jenis Kelamin: <br>
        <input type="radio" name="jenis_kelamin" value="L" <?= ($data['jenis_kelamin']=="L") ? "checked" : "" ?>> L
        <input type="radio" name="jenis_kelamin" value="P" <?= ($data['jenis_kelamin']=="P") ? "checked" : "" ?>> P<br>
        Tanggal Lahir: <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>"><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
