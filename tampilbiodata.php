<!DOCTYPE html>
<html lang="id">
    <body>
    <h2 style="text-align:center;">Data User</h2>
    <style>
        table {
        width: 60%;
        margin: 20px auto;
        }
        th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
        }
        th {
        background: gray;
        }
    </style>
    <?php
        include "koneksi-db.php";
        $connection = new mysqli($host, $root, $password, $dbmahasiswa);
        if ($connection->connect_error) {
            die("Koneksi gagal: " . $connection->connect_error);
        }
        $sql = "SELECT * FROM biodata";
        $result = $connection->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr>";
            echo "<th>NIM</th>";
            echo "<th>Nama Lengkap</th>";
            echo "<th>Detail Data</th>";
            echo "<th>Aksi</th>";
            echo "</tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row["nim"]."</td>";
                echo "<td>".$row["nama_lengkap"]."</td>";
                echo "<td><a href='detailbiodata.php?nim=".$row['nim']."'>Lihat Detail</a></td>";
                echo "<td><a href='editbiodata.php?nim=".$row['nim']."'>Update</a> || 
                        <a href='deletebiodata.php?nim=".$row['nim']."'>Delete</a></td>";

                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Tidak ada data.</p>";
        }

        $connection->close();
    ?>

    <p style="text-align: center;"><a href="biodata.php">Input Biodata</a></p>
</body>
</html>
