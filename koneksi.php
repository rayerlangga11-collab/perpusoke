<?php
$host = "localhost";
$user = "root";
$pass = "";
// Pastikan nama database di bawah ini SAMA PERSIS dengan hasil deteksi 'cek_db.php' kamu tadi
$db   = "db_perpustakaan"; 

// Langsung konek dengan database dalam satu baris
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (mysqli_connect_errno()) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>