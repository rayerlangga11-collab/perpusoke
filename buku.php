<?php session_start(); include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container-konten">
        <h2>Daftar Buku</h2>
        <?php if($_SESSION['role'] == 'petugas') { ?><a href="tambah_buku.php" class="btn btn-tambah">+ Tambah</a><?php } ?>
        <table>
            <tr><th>ID Buku</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><?php if($_SESSION['role'] == 'petugas') { ?><th>Aksi</th><?php } ?></tr>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM buku");
            while($d = mysqli_fetch_array($q)) {
                echo "<tr><td>".$d['id_buku']."</td><td>".$d['judul']."</td><td>".$d['penulis']."</td><td>".$d['penerbit']."</td><td>".$d['tahun_terbit']."</td><td>".$d['stok']."</td>";
                if($_SESSION['role'] == 'petugas') {
                    echo "<td><a href='edit_buku.php?id=".$d['id_buku']."' class='btn btn-edit'>Edit</a> <a href='hapus_buku.php?id=".$d['id_buku']."' class='btn btn-hapus'>Hapus</a></td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>