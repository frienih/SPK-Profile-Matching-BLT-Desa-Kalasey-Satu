<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($konek, $_POST['username']);
    $password = mysqli_real_escape_string($konek, $_POST['password']);
    
    // Ambil data user dari database
    $query = "SELECT * FROM pm_users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($konek, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        // Simpan username dan nama_admin di session
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_admin'] = $data['nama_admin']; // Pastikan kolom ini ada di database
        
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="login">
        <div class="login-area">
            <h3>SPK-BLT Desa Kalasey Satu</h3>
            <form action="login.php" method="post">
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-primary-login">Login</button>
            </form>
        </div>
    </section>
</body>
</html>
