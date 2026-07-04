<?php 
session_start(); 
if(!isset($_SESSION['id_user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html>
<head><title>Perpustakaan</title><link rel="stylesheet" href="style.css"></head>
<body class="layout-utama">
    <div class="sidebar">
        <h2>Perpustakaan</h2>
        <a href="dashboard.php" target="panel_kanan">📊 Dashboard</a>
        <a href="buku.php" target="panel_kanan">📚 Data Buku</a>
        <?php if($_SESSION['role'] == 'petugas') { ?>
            <a href="anggota.php" target="panel_kanan">👥 Data Anggota</a>
            <a href="peminjaman.php" target="panel_kanan">🔄 Peminjaman</a>
        <?php } else { ?>
            <a href="peminjaman_anggota.php" target="panel_kanan">📖 Pinjam Buku</a>
            <a href="pesanan_saya.php" target="panel_kanan">🧾 Pesanan Saya</a>
        <?php } ?>
        <a href="logout.php" style="color:#ff6b6b; margin-top:auto;">🚪 Keluar</a>
    </div>
    <iframe name="panel_kanan" src="dashboard.php" class="konten-panel"></iframe>
</body>
</html> 