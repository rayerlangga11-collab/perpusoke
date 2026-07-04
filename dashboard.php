<?php 
session_start(); 
require_once 'koneksi.php'; 

// Proteksi halaman
if(!isset($_SESSION['id_user'])) {
    die("Silakan login terlebih dahulu!");
}

$role = $_SESSION['role'];
$nama_user = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Canggih</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta http-equiv="refresh" content="30">
    <style>
        .dashboard-header { background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .dashboard-header h2 { margin: 0 0 5px 0; font-size: 24px; }
        .dashboard-header p { margin: 0; opacity: 0.9; }
        
        .widget-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .widget-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #3498db; }
        .widget-card h3 { margin: 0; color: #7f8c8d; font-size: 14px; text-transform: uppercase; }
        .widget-card .angka { font-size: 32px; font-weight: bold; color: #2c3e50; margin: 10px 0 0 0; }
        
        .chart-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px; }
        .chart-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .alert-kuning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ffeeba; }
    </style>
</head>
<body>
<div class="container-konten">

    <?php if($role == 'petugas') { 
        // --- LOGIKA DASHBOARD PETUGAS ---
        
        // Menghitung Statistik
        $t_buku = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(stok) as total FROM buku"))['total'];
        $t_pinjam = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM detail_peminjaman WHERE status='pinjam'"))['total'];
        $t_anggota = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota"))['total'];
    ?>
        <div class="dashboard-header">
            <h2>Selamat bekerja, <?php echo $nama_user; ?>! 👨‍💼</h2>
            <p>Sistem memantau peminjaman dan stok buku secara real-time.</p>
        </div>

        <div class="widget-grid">
            <div class="widget-card" style="border-color: #3498db;">
                <h3>Total Stok Buku</h3>
                <div class="angka"><?php echo $t_buku ? $t_buku : 0; ?></div>
            </div>
            <div class="widget-card" style="border-color: #e67e22;">
                <h3>Buku Sedang Dipinjam</h3>
                <div class="angka"><?php echo $t_pinjam; ?></div>
            </div>
            <div class="widget-card" style="border-color: #2ecc71;">
                <h3>Total Anggota Aktif</h3>
                <div class="angka"><?php echo $t_anggota; ?></div>
            </div>
        </div>

        <div class="chart-grid">
            <div class="chart-card">
                <h3 style="margin-top:0; color:#2c3e50;">📈 Top 5 Buku Paling Sering Dipinjam</h3>
                <canvas id="barChart"></canvas>
            </div>
            
            <div class="chart-card">
                <h3 style="margin-top:0; color:#2c3e50;">📊 Rasio Sirkulasi Buku</h3>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

        <?php
        // Mengambil data untuk Bar Chart (Buku Terlaris)
        $label_buku = ""; $data_laris = "";
        $q_laris = mysqli_query($koneksi, "SELECT b.judul, COUNT(d.id_buku) as total FROM detail_peminjaman d JOIN buku b ON d.id_buku = b.id_buku GROUP BY d.id_buku ORDER BY total DESC LIMIT 5");
        while($r = mysqli_fetch_array($q_laris)) { 
            $label_buku .= "'" . substr($r['judul'], 0, 15) . "...',"; 
            $data_laris .= $r['total'] . ","; 
        }
        ?>

        <script>
            // Render Bar Chart
            new Chart(document.getElementById('barChart'), { 
                type: 'bar', 
                data: { 
                    labels: [<?php echo $label_buku; ?>], 
                    datasets: [{ 
                        label: 'Kali Dipinjam', 
                        data: [<?php echo $data_laris; ?>], 
                        backgroundColor: '#3498db',
                        borderRadius: 5
                    }] 
                },
                options: { responsive: true }
            });

            // Render Pie Chart (Perbandingan Buku Tersedia vs Dipinjam)
            new Chart(document.getElementById('pieChart'), { 
                type: 'doughnut', 
                data: { 
                    labels: ['Tersedia di Rak', 'Sedang Dipinjam'], 
                    datasets: [{ 
                        data: [<?php echo ($t_buku ? $t_buku : 0); ?>, <?php echo $t_pinjam; ?>], 
                        backgroundColor: ['#2ecc71', '#e74c3c'] 
                    }] 
                },
                options: { responsive: true }
            });
        </script>

    <?php } else { 
        // --- LOGIKA DASHBOARD ANGGOTA ---
        
        $id = $_SESSION['id_user'];
        $tgl_sekarang = date('Y-m-d');

        // Menghitung Statistik Anggota
        $m_pinjam = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi=p.no_transaksi WHERE p.id_member='$id' AND d.status='pinjam'"))['total'];
        $m_denda = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(denda) as total FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi=p.no_transaksi WHERE p.id_member='$id'"))['total'];
    ?>
        
        <div class="dashboard-header" style="background: linear-gradient(135deg, #27ae60, #2ecc71);">
            <h2>Selamat datang, <?php echo $nama_user; ?>! 📚</h2>
            <p>Jelajahi dunia melalui buku. Jangan lupa cek tenggat waktu pengembalianmu ya!</p>
        </div>

        <div class="widget-grid">
            <div class="widget-card" style="border-color: #f39c12;">
                <h3>Buku Sedang Dipinjam</h3>
                <div class="angka"><?php echo $m_pinjam; ?></div>
            </div>
            <div class="widget-card" style="border-color: #e74c3c;">
                <h3>Total Tagihan Denda</h3>
                <div class="angka">Rp <?php echo number_format($m_denda ? $m_denda : 0, 0, ',', '.'); ?></div>
            </div>
        </div>

        <?php
        // Notifikasi Peringatan Tenggat Waktu
        $q_warn = mysqli_query($koneksi, "SELECT b.judul, p.tgl_kembali, DATEDIFF(p.tgl_kembali, '$tgl_sekarang') as sisa_hari 
                  FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi = p.no_transaksi 
                  JOIN buku b ON d.id_buku = b.id_buku 
                  WHERE p.id_member = '$id' AND d.status = 'pinjam' 
                  AND DATEDIFF(p.tgl_kembali, '$tgl_sekarang') <= 2");
        
        while($w = mysqli_fetch_array($q_warn)) { 
            $pesan = ($w['sisa_hari'] < 0) ? "<strong>TERLAMBAT!</strong> Denda berjalan." : "Tenggat dalam {$w['sisa_hari']} hari.";
            echo "<div class='alert-kuning'>⚠️ Peringatan: Buku '<b>{$w['judul']}</b>' harus dikembalikan pada {$w['tgl_kembali']}. $pesan</div>"; 
        }
        ?>

        <div class="chart-card" style="margin-top: 20px;">
            <h3 style="margin-top:0;">📝 Riwayat Aktivitas Peminjaman Anda</h3>
            <table>
                <tr><th>Buku</th><th>Tgl Pinjam</th><th>Tenggat</th><th>Status</th></tr>
                <?php
                $q = mysqli_query($koneksi, "SELECT b.judul, p.tgl_pinjam, p.tgl_kembali, d.status 
                     FROM detail_peminjaman d JOIN peminjaman p ON d.no_transaksi = p.no_transaksi 
                     JOIN buku b ON d.id_buku = b.id_buku WHERE p.id_member = '$id' ORDER BY p.tgl_pinjam DESC");
                     
                while($d = mysqli_fetch_array($q)) { 
                    $warna = ($d['status'] == 'pinjam') ? 'orange' : 'green';
                    echo "<tr>
                            <td>{$d['judul']}</td>
                            <td>{$d['tgl_pinjam']}</td>
                            <td>{$d['tgl_kembali']}</td>
                            <td style='color:$warna; font-weight:bold;'>".strtoupper($d['status'])."</td>
                          </tr>"; 
                }
                ?>
            </table>
        </div>

    <?php } ?>
</div>
</body>
</html>