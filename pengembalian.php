<?php
include 'koneksi.php';
$id_detail = $_GET['id'];
$tgl_sekarang = date('Y-m-d');

// Ambil tenggat waktu
$q = mysqli_query($koneksi, "SELECT p.tgl_kembali FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi = p.no_transaksi WHERE d.id_detail = '$id_detail'");
$data = mysqli_fetch_array($q);
$tgl_tenggat = $data['tgl_kembali'];

// Hitung denda
$denda = 0; $pesan = "Pengembalian Tepat Waktu.";
if(strtotime($tgl_sekarang) > strtotime($tgl_tenggat)){
    $selisih = strtotime($tgl_sekarang) - strtotime($tgl_tenggat);
    $hari = floor($selisih / (60 * 60 * 24));
    $denda = $hari * 10000; // Denda 10.000 per hari
    $pesan = "Terlambat $hari hari. Total Denda: Rp $denda";
}

// Update status dan denda di tabel detail_peminjaman
mysqli_query($koneksi, "UPDATE detail_peminjaman SET status='kembali', tgl_dikembalikan='$tgl_sekarang', denda='$denda' WHERE id_detail='$id_detail'");
echo "<script>alert('$pesan'); window.location='peminjaman.php';</script>";
?>