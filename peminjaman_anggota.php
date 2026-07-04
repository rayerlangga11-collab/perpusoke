<?php 
session_start(); 
require_once 'koneksi.php'; 

// Pastikan yang mengakses adalah anggota yang sudah login
if(!isset($_SESSION['id_user'])) {
    die("Silakan login terlebih dahulu.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* --- PERBAIKAN DESAIN SEARCH BOX --- */
        .search-box { 
            background: white; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; /* Membuat semua elemen sejajar secara vertikal */
            gap: 10px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        }
        .search-box select { 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            width: 150px; 
            font-size: 14px;
            outline: none;
        }
        .search-box input[type="text"] { 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            flex: 1; /* Membuat kolom teks memanjang mengisi sisa ruang kosong */
            font-size: 14px;
            outline: none;
        }
        .search-box .btn {
            padding: 10px 15px;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        /* --- Desain Pop-up Modal --- */
        .modal { display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: #fff; margin: 10% auto; padding: 20px; border-radius: 8px; width: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .peraturan-box { background: #f9f9f9; padding: 15px; border-left: 5px solid #f44336; margin-bottom: 15px; font-size: 14px; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="container-konten">
        <h2>📖 Peminjaman Buku</h2>

        <form method="GET" class="search-box">
            <select name="filter" required>
                <option value="judul">Judul Buku</option>
                <option value="penulis">Penulis</option>
                <option value="tahun_terbit">Tahun Terbit</option>
            </select>
            <input type="text" name="keyword" placeholder="Ketik kata kunci pencarian di sini..." required>
            <button type="submit" class="btn btn-tambah">Cari Buku</button>
            <a href="peminjaman_anggota.php" class="btn btn-hapus">Reset</a>
        </form>

        <table>
            <tr><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>
            <?php
            // Logika Pencarian
            $where = "";
            if(isset($_GET['keyword'])){
                $filter = $_GET['filter'];
                $keyword = $_GET['keyword'];
                $where = "WHERE $filter LIKE '%$keyword%'";
            }

            $q = mysqli_query($koneksi, "SELECT * FROM buku $where");
            while($d = mysqli_fetch_array($q)) {
                echo "<tr>
                        <td>{$d['judul']}</td>
                        <td>{$d['penulis']}</td>
                        <td>{$d['tahun_terbit']}</td>
                        <td>{$d['stok']}</td>
                        <td>";
                
                // Cek stok, jika habis tombol dimatikan
                if($d['stok'] > 0) {
                    echo "<button onclick=\"bukaModal('{$d['id_buku']}', '{$d['judul']}')\" class='btn btn-tambah'>Booking Buku</button>";
                } else {
                    echo "<span style='color:red; font-weight:bold;'>Stok Habis</span>";
                }
                
                echo "</td></tr>";
            }
            ?>
        </table>
    </div>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-top:0;">Konfirmasi Peminjaman</h3>
            <p>Buku yang akan dipinjam: <strong id="judulBukuDipilih" style="color:#008CBA;"></strong></p>
            
            <div class="peraturan-box">
                <b>⚠️ PERATURAN PEMINJAMAN:</b>
                <ul>
                    <li>Lama waktu peminjaman maksimal adalah <b>7 hari</b> sejak di-booking.</li>
                    <li>Keterlambatan pengembalian akan dikenakan denda sebesar <b>Rp 10.000 / hari</b>.</li>
                    <li>Peminjam wajib menjaga kondisi fisik buku. Kerusakan atau kehilangan menjadi tanggung jawab peminjam.</li>
                </ul>
            </div>

            <form method="POST">
                <input type="hidden" name="id_buku" id="idBukuInput">
                
                <label style="display:flex; align-items:center; gap:10px; cursor:pointer; margin-bottom: 20px;">
                    <input type="checkbox" required style="width:20px; height:20px;"> 
                    Saya telah membaca, memahami, dan menyetujui seluruh peraturan di atas.
                </label>

                <button type="submit" name="booking" class="btn btn-tambah" style="width: 100%; margin-bottom: 10px;">Konfirmasi & Dapatkan Kode Transaksi</button>
                <button type="button" class="btn btn-hapus" onclick="tutupModal()" style="width: 100%;">Batal</button>
            </form>
        </div>
    </div>

    <?php
    // Proses Backend Saat Tombol Booking Ditekan
    if(isset($_POST['booking'])){
        $id_buku = $_POST['id_buku'];
        $id_member = $_SESSION['id_user'];
        // Generate kode transaksi otomatis
        $no_transaksi = "PMJ-" . date('ymdHis') . rand(10,99); 
        $tgl_pinjam = date('Y-m-d');
        $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

        // Masukkan data ke tabel peminjaman
        mysqli_query($koneksi, "INSERT INTO peminjaman (no_transaksi, id_member, tgl_pinjam, tgl_kembali) VALUES ('$no_transaksi', '$id_member', '$tgl_pinjam', '$tgl_kembali')");
        
        // Masukkan data ke tabel detail_peminjaman
        mysqli_query($koneksi, "INSERT INTO detail_peminjaman (no_transaksi, id_buku, status, denda) VALUES ('$no_transaksi', '$id_buku', 'pinjam', 0)");
        
        // Kurangi stok buku secara otomatis
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");

        echo "<script>alert('Booking berhasil! Kode transaksi Anda: $no_transaksi'); window.location='pesanan_saya.php';</script>";
    }
    ?>

    <script>
        var modal = document.getElementById("myModal");
        function bukaModal(idBuku, judulBuku) {
            document.getElementById("idBukuInput").value = idBuku;
            document.getElementById("judulBukuDipilih").innerText = judulBuku;
            modal.style.display = "block";
        }
        function tutupModal() {
            modal.style.display = "none";
        }
    </script>
</body>
</html>