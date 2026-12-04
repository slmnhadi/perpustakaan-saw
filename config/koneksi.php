<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_perpustakaan_saw"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>