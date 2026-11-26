<?php

$namahost = "localhost";
$namauser = "root";
$passworduser = ""; 

$koneksi = mysqli_connect($namahost, $namauser, $passworduser);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi ke MySQL berhasil!";
?>