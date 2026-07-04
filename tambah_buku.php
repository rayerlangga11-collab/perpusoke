<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Tambah Buku</h2>
        <form method="POST">
            <input type="text" name="id" placeholder="ID Buku" required>
            <input type="text" name="judul" placeholder="Judul" required>
            <input type="text" name="penulis" placeholder="Penulis" required>
            <input type="text" name="penerbit" placeholder="Penerbit" required>
            <input type="number" name="tahun" placeholder="Tahun Terbit" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button>
            <a href="buku.php" class="btn btn-hapus">Batal</a>
        </form>
        <?php
        if(isset($_POST['simpan'])){ include 'koneksi.php';
            mysqli_query($koneksi, "INSERT INTO buku VALUES ('".$_POST['id']."','".$_POST['judul']."','".$_POST['penulis']."','".$_POST['penerbit']."','".$_POST['tahun']."','".$_POST['stok']."')");
            echo "<script>window.location='buku.php';</script>";
        }
        ?>
    </div>
</body></html>