<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Tambah Anggota</h2>
        <form method="POST">
            <input type="text" name="id" placeholder="ID Member" required>
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="text" name="telp" placeholder="Telepon" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button> <a href="anggota.php" class="btn btn-hapus">Batal</a>
        </form>
        <?php
        if(isset($_POST['simpan'])){ include 'koneksi.php';
            mysqli_query($koneksi, "INSERT INTO anggota VALUES ('".$_POST['id']."','".$_POST['nama']."','".$_POST['email']."','".$_POST['telp']."','".$_POST['alamat']."','".$_POST['pass']."')");
            echo "<script>window.location='anggota.php';</script>";
        }
        ?>
    </div>
</body></html>