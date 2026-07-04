<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Daftar Petugas</h2>
        <a href="tambah_petugas.php" class="btn btn-tambah">+ Tambah</a>
        <table>
            <tr><th>ID Petugas</th><th>Nama</th><th>Jabatan</th><th>Email</th></tr>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM petugas");
            while($d = mysqli_fetch_array($q)) { echo "<tr><td>".$d['id_petugas']."</td><td>".$d['nama']."</td><td>".$d['jabatan']."</td><td>".$d['email']."</td></tr>"; }
            ?>
        </table>
    </div>
</body></html>