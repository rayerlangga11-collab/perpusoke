<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
    <div class="container-konten"><h2>Form Peminjaman</h2>
        <form method="POST">
            <input type="text" name="no_transaksi" placeholder="No Transaksi (Cth: PMJ-001)" required>
            <select name="id_member" required><option value="">-- Pilih Anggota --</option>
                <?php $a=mysqli_query($koneksi,"SELECT * FROM anggota"); while($d=mysqli_fetch_array($a)){ echo "<option value='".$d['id_member']."'>".$d['nama']."</option>"; } ?>
            </select>
            <select name="id_buku" required><option value="">-- Pilih Buku --</option>
                <?php $b=mysqli_query($koneksi,"SELECT * FROM buku"); while($d=mysqli_fetch_array($b)){ echo "<option value='".$d['id_buku']."'>".$d['judul']."</option>"; } ?>
            </select>
            <label>Tanggal Pinjam</label><input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d');?>" required>
            <label>Tanggal Kembali (Tenggat)</label><input type="date" name="tgl_kembali" value="<?php echo date('Y-m-d', strtotime('+7 days'));?>" required>
            <button type="submit" name="proses" class="btn btn-tambah">Proses</button> <a href="peminjaman.php" class="btn btn-hapus">Batal</a>
        </form>
        <?php
        if (isset($_POST['proses'])) {
            $no = $_POST['no_transaksi']; $idm = $_POST['id_member']; $idb = $_POST['id_buku'];
            $tgl_p = $_POST['tgl_pinjam']; $tgl_k = $_POST['tgl_kembali'];
            // Insert ke tabel peminjaman utama (jika no transaksi belum ada)
            $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE no_transaksi='$no'");
            if(mysqli_num_rows($cek) == 0){
                mysqli_query($koneksi, "INSERT INTO peminjaman (no_transaksi, id_member, tgl_pinjam, tgl_kembali) VALUES ('$no', '$idm', '$tgl_p', '$tgl_k')");
            }
            // Insert ke detail
            mysqli_query($koneksi, "INSERT INTO detail_peminjaman (no_transaksi, id_buku, status, denda) VALUES ('$no', '$idb', 'pinjam', 0)");
            echo "<script>window.location='peminjaman.php';</script>";
        }
        ?>
    </div>
</body></html>