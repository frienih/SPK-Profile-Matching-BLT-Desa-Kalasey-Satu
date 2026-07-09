<?php
session_start();
if (isset($_SESSION['nama_admin'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <style>
        /* Style Global */
        * {
            box-sizing: border-box;
            font-family: 'Source Sans Pro', sans-serif;
            margin: 0;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f2f3f7;
        }

        /* Welcome Page */
        .welcome-page {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 650px;
        }

        .welcome-page img {
            border-radius: 50%;
            border: 2px solid #1b4965;
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }

        .welcome-page h1 {
            color: #1f4369;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome-page h2 {
            color: #1f4369;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-primary-login {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background: #1f4369;
            border: none;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary-login:hover {
            background: #11253a;
            transform: scale(1.03);
        }

        /* Style Login Page */
        .login {
            background: #f2f3f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-area {
            background: #fff;
            padding: 55px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.12);
            text-align: center;
            width: 90%;
            max-width: 500px;
        }

        .login-area h3 {
            margin-bottom: 15px;
            color: #1f4369;
            font-size: 32px;
            font-weight: bold;
        }

        .input-group {
            margin-bottom: 12px;
            width: 100%;
            text-align: left;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #1b4965;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #1f4369;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }
    </style>
</head>
<body>
    <div class="welcome-page">
        <img src="gambar/logo blt.webp" alt="Logo">
        <h1>Selamat Datang di</h1>
        <h2>Sistem Pendukung Keputusan untuk Seleksi Penerima BLT <br>Desa Kalasey Satu</h2>
        <button onclick="location.href='login.php'" class="btn-primary-login">Selanjutnya</button>
    </div>
</body>
</html>
