<?php
session_start();
require_once 'koneksi.php';

// Proteksi: Pastikan hanya admin/petugas yang bisa masuk halaman ini
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'petugas') {
    die("Akses Ditolak. Hanya petugas yang dapat mengakses halaman ini.");
}

// LOGIKA BACKEND: PROSES PENGEMBALIAN BUKU
if(isset($_POST['kembalikan'])) {
    $no_trx = $_POST['no_transaksi'];
    $id_buku = $_POST['id_buku'];
    
    // 1. Ambil data tenggat waktu dari database
    $q_tenggat = mysqli_query($koneksi, "SELECT tgl_kembali FROM peminjaman WHERE no_transaksi='$no_trx'");
    $d_tenggat = mysqli_fetch_array($q_tenggat);
    
    $tgl_kembali_seharusnya = $d_tenggat['tgl_kembali'];
    $tgl_sekarang = date('Y-m-d'); // Waktu real-time saat tombol ditekan
    
    // 2. Hitung denda keterlambatan (Rp 10.000 / hari)
    $denda = 0;
    if(strtotime($tgl_sekarang) > strtotime($tgl_kembali_seharusnya)){
        $selisih = strtotime($tgl_sekarang) - strtotime($tgl_kembali_seharusnya);
        $hari_telat = floor($selisih / (60 * 60 * 24));
        $denda = $hari_telat * 10000;
    }

    // 3. Update status menjadi 'kembali', catat denda, dan catat tanggal dikembalikan
    mysqli_query($koneksi, "UPDATE detail_peminjaman 
                            SET status='kembali', denda='$denda', tgl_dikembalikan='$tgl_sekarang' 
                            WHERE no_transaksi='$no_trx' AND id_buku='$id_buku'");
    
    // 4. Kembalikan stok buku (+1) secara otomatis
    mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");

    echo "<script>alert('Buku berhasil dikembalikan!\\nDenda Terlambat: Rp " . number_format($denda,0,',','.') . "'); window.location='peminjaman.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Peminjaman</title>
    <link rel="stylesheet" href="style.css">
    
    <meta http-equiv="refresh" content="30">
    
    <style>
        .search-box { background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); align-items: center; }
        .search-box input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex: 1; outline: none; font-size: 14px; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; }
        .bg-pinjam { background-color: #ff9800; }
        .bg-kembali { background-color: #4CAF50; }
    </style>
</head>
<body>
    <div class="container-konten">
        <h2>🔄 Kelola Transaksi Peminjaman</h2>
        
        <form method="GET" class="search-box">
            <input type="text" name="keyword" placeholder="Scan/Ketik Kode Transaksi (PMJ-...) atau Nama Anggota di sini..." required value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
            <button type="submit" class="btn btn-tambah">Cari Data</button>
            <a href="peminjaman.php" class="btn btn-hapus">Tampilkan Semua</a>
        </form>

        <table>
            <tr>
                <th>Kode Trx</th>
                <th>Nama Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tenggat</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
            <?php
            // Logika filter pencarian admin
            $where = "";
            if(isset($_GET['keyword']) && $_GET['keyword'] != ''){
                $kw = $_GET['keyword'];
                $where = "WHERE p.no_transaksi LIKE '%$kw%' OR a.nama LIKE '%$kw%'";
            }

            // Gabungkan 4 tabel sekaligus agar data super lengkap
            $q = mysqli_query($koneksi, "
                SELECT p.no_transaksi, a.nama as nama_anggota, b.judul, b.id_buku, p.tgl_pinjam, p.tgl_kembali, d.status, d.denda, d.tgl_dikembalikan 
                FROM peminjaman p 
                JOIN detail_peminjaman d ON p.no_transaksi = d.no_transaksi 
                JOIN buku b ON d.id_buku = b.id_buku 
                JOIN anggota a ON p.id_member = a.id_member 
                $where 
                ORDER BY d.status DESC, p.tgl_pinjam DESC
            ");

            while($d = mysqli_fetch_array($q)) {
                // Beri warna status agar mudah dilihat admin
                $status_badge = ($d['status'] == 'pinjam') ? "<span class='badge bg-pinjam'>DIPINJAM</span>" : "<span class='badge bg-kembali'>KEMBALI</span>";
                
                echo "<tr>
                        <td><strong style='font-family:monospace; font-size:14px;'>{$d['no_transaksi']}</strong></td>
                        <td>{$d['nama_anggota']}</td>
                        <td>{$d['judul']}</td>
                        <td>{$d['tgl_pinjam']}</td>
                        <td>{$d['tgl_kembali']}</td>
                        <td>{$status_badge}</td>
                        <td>Rp " . number_format($d['denda'],0,',','.') . "</td>
                        <td style='text-align:center;'>";
                
                // Jika status masih pinjam, munculkan tombol "Proses Kembali"
                if($d['status'] == 'pinjam') {
                    echo "<form method='POST' onsubmit=\"return confirm('Konfirmasi: Apakah buku ini sudah dikembalikan secara fisik?');\">
                            <input type='hidden' name='no_transaksi' value='{$d['no_transaksi']}'>
                            <input type='hidden' name='id_buku' value='{$d['id_buku']}'>
                            <button type='submit' name='kembalikan' class='btn btn-tambah' style='background-color:#4CAF50;'>Proses Kembali</button>
                          </form>";
                } else {
                    // Jika sudah kembali, tampilkan tanggal pengembaliannya
                    echo "<span style='color:#777; font-size:12px;'>Selesai pada:<br><b>{$d['tgl_dikembalikan']}</b></span>";
                }
                echo "</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>