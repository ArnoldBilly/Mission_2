<?php
    $host="localhost";
    $root="root";
    $password="";
    $dbmahasiswa="mahasiswa";
    
    $koneksi=mysqli_connect($host, $root, $password, $dbmahasiswa);

    if(mysqli_connect_errno()) {
        echo "Gagal masuk ke database " .mysqli_connect_errno();
    }
?>