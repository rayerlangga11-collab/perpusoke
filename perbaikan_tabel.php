<?php
// 1. Hubungkan ke database
$koneksi = mysqli_connect("localhost", "root", "", "db_perpustakaan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. Cek database mana yang dipakai
$db_check = mysqli_query($koneksi, "SELECT DATABASE()");
$row = mysqli_fetch_array($db_check);
echo "Sedang menggunakan database: <b>" . $row[0] . "</b><br><br>";

// 3. Paksa buat tabel jika belum ada
$sql = "CREATE TABLE IF NOT EXISTS `detail_peminjaman` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(20) NOT NULL,
  `id_buku` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `denda` int DEFAULT 0,
  `tgl_dikembalikan` date DEFAULT NULL,
  PRIMARY KEY (`id_detail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($koneksi, $sql)) {
    echo "✅ SUKSES: Tabel 'detail_peminjaman' berhasil dibuat/sudah ada.";
} else {
    echo "❌ ERROR: " . mysqli_error($koneksi);
}
?>