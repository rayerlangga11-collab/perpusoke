<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Tambah Petugas</h2>
        <form method="POST">
            <input type="text" name="id" placeholder="ID Petugas" required>
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="jabatan" placeholder="Jabatan" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button> <a href="petugas.php" class="btn btn-hapus">Batal</a>
        </form>
        <?php
        if(isset($_POST['simpan'])){ include 'koneksi.php';
            mysqli_query($koneksi, "INSERT INTO petugas VALUES ('".$_POST['id']."','".$_POST['nama']."','".$_POST['jabatan']."','".$_POST['pass']."','".$_POST['email']."')");
            echo "<script>window.location='petugas.php';</script>";
        }
        ?>
    </div>
</body></html>