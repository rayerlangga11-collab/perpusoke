<?php
// Script ini akan memaksa MySQL memberitahu daftar database yang ada
$koneksi = mysqli_connect("localhost", "root", "");

if (!$koneksi) {
    die("Koneksi ke MySQL gagal: " . mysqli_connect_error());
}

$query = mysqli_query($koneksi, "SHOW DATABASES");
echo "<h2>Daftar Database yang terdeteksi:</h2><ul>";
while($db = mysqli_fetch_array($query)) {
    echo "<li>" . $db[0] . "</li>";
}
echo "</ul>";
echo "<p><b>Pilih salah satu nama dari daftar di atas yang paling mirip dengan 'Perpustakaan'.</b></p>";
?>