<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
</head>
<body>
    <h1>Form Biodata</h1>
    <form method="POST" action="biodata-db.php">
        <div>
            NIM
            <input type="text" name="nim" required>
        </div>
        <div>
            Nama
            <input type="text" name="nama_lengkap" required>
        </div>
        <div>
            Jenis Kelamin <br>
            <input type="radio" value="L" name="jenis_kelamin">
            L
            <input type="radio" value="P" name="jenis_kelamin">
            P<br>
        </div>
        <div>
            Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir">
        </div>
        <button type="submit">Submit</button>
        
        <!-- <h1>Biodata</h1>
        <b>NIM: </b> <?= isset($_POST['nim']) ? $_POST['nim'] : ""?><br>
        <b>Nama: </b> <?= isset($_POST['nama_lengkap']) ? $_POST['nama_lengkap'] : ""?><br>
        <b>Jenis Kelamin: </b> <?= isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : ""?><br>
        <b>Tanggal Lahir </b> <?= isset($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : ""?><br> -->
    </form>
</body>
</html>