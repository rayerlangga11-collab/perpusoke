<?php 
session_start(); 
require_once 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body class="login-body">
    <div class="login-box">
        <h2>Login Perpustakaan</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username/ID Member" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-tambah" style="width:100%;">Login</button>
        </form>
        <?php
        if(isset($_POST['login'])){
            $u = $_POST['username']; $p = $_POST['password'];
            // Cek Petugas
            $q = mysqli_query($koneksi, "SELECT * FROM petugas WHERE (nama='$u' OR id_petugas='$u') AND password='$p'");
            if(mysqli_num_rows($q) > 0){
                $d = mysqli_fetch_array($q);
                $_SESSION['role'] = 'petugas'; $_SESSION['id_user'] = $d['id_petugas']; $_SESSION['nama'] = $d['nama'];
                header("Location: index.php");
            } else {
                // Cek Anggota
                $q = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_member='$u' AND password='$p'");
                if(mysqli_num_rows($q) > 0){
                    $d = mysqli_fetch_array($q);
                    $_SESSION['role'] = 'anggota'; $_SESSION['id_user'] = $d['id_member']; $_SESSION['nama'] = $d['nama'];
                    header("Location: index.php");
                } else { echo "<p style='color:red;'>Login Gagal!</p>"; }
            }
        }
        ?>
    </div>
</body>
</html>