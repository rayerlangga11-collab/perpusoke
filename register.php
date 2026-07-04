<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body class="login-body">
    <div class="login-box">
        <h2 style="text-align:center;">Daftar Anggota</h2>
        <form method="POST" action="">
            <input type="text" name="id" placeholder="ID Member (Cth: member01)" required>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="text" name="telepon" placeholder="No Telepon" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="register" value="Daftar" class="btn btn-edit" style="width:100%;">
            <p style="text-align:center;"><a href="login.php">Batal & Kembali Login</a></p>
        </form>
        <?php
        if(isset($_POST['register'])){
            $id=$_POST['id']; $nama=$_POST['nama']; $email=$_POST['email']; 
            $telp=$_POST['telepon']; $alamat=$_POST['alamat']; $pass=$_POST['password'];
            mysqli_query($koneksi, "INSERT INTO anggota VALUES ('$id','$nama','$email','$telp','$alamat','$pass')");
            echo "<script>alert('Berhasil Daftar!'); window.location='login.php';</script>";
        }
        ?>
    </div>
</body>
</html>