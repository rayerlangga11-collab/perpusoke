<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Daftar Anggota</h2>
        <a href="tambah_anggota.php" class="btn btn-tambah">+ Tambah</a>
        <table>
            <tr><th>ID Member</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th></tr>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM anggota");
            while($d = mysqli_fetch_array($q)) { echo "<tr><td>".$d['id_member']."</td><td>".$d['nama']."</td><td>".$d['email']."</td><td>".$d['telepon']."</td><td>".$d['alamat']."</td></tr>"; }
            ?>
        </table>
    </div>
</body></html>