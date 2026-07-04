<?php include 'koneksi.php'; $d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='".$_GET['id']."'")); ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Edit Buku</h2>
        <form method="POST">
            <input type="text" name="judul" value="<?php echo $d['judul'];?>" required>
            <input type="text" name="penulis" value="<?php echo $d['penulis'];?>" required>
            <input type="text" name="penerbit" value="<?php echo $d['penerbit'];?>" required>
            <input type="number" name="tahun" value="<?php echo $d['tahun_terbit'];?>" required>
            <input type="number" name="stok" value="<?php echo $d['stok'];?>" required>
            <button type="submit" name="update" class="btn btn-edit">Update</button>
            <a href="buku.php" class="btn btn-hapus">Batal</a>
        </form>
        <?php
        if(isset($_POST['update'])){
            mysqli_query($koneksi, "UPDATE buku SET judul='".$_POST['judul']."', penulis='".$_POST['penulis']."', penerbit='".$_POST['penerbit']."', tahun_terbit='".$_POST['tahun']."', stok='".$_POST['stok']."' WHERE id_buku='".$_GET['id']."'");
            echo "<script>window.location='buku.php';</script>";
        }
        ?>
    </div>
</body></html>