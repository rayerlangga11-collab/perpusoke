<?php 
session_start(); 
require_once __DIR__ . '/koneksi.php'; 
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
<div class="container-konten">
    <h2>Tiket Transaksi</h2>
    <?php $q = mysqli_query($koneksi, "SELECT p.no_transaksi, b.judul FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi=p.no_transaksi JOIN buku b ON d.id_buku=b.id_buku WHERE p.id_member='".$_SESSION['id_user']."'");
    while($d = mysqli_fetch_array($q)) {
        echo "<div style='border:1px solid #ccc; padding:15px; margin-bottom:10px;'>
              <strong>KODE: {$d['no_transaksi']}</strong><br>Buku: {$d['judul']}</div>";
    } ?>
</div></body></html>