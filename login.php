<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: tampilDataBrg.php");
    exit();
}

$error_message = '';
if (isset($_POST['login'])) {
    require 'koneksi.php';
    $username = mysqli_real_escape_string($koneksi, $_POST['kode_brg']);
    $password = $_POST['password'];

    $sql   = "SELECT * FROM barang WHERE BINARY kode_brg = '$username' LIMIT 1";
    $query = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($query) == 1) {
        $data = mysqli_fetch_assoc($query);
        if (password_verify($password, $data['password'])) {
            $_SESSION['username'] = $data['kode_brg'];
            $_SESSION['nama']     = $data['nama_barang'];
            header("Location: tampilDataBrg.php");
            exit();
        } else {
            $error_message = 'Password salah!';
        }
    } else {
        $error_message = 'Kode barang tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
    <div class="container-xs" style="text-align:left; max-width:400px;">
        <div class="identity">
            Sistem Inventaris Barang<br>
            Robert Ang | A12.2024.07160
        </div>

        <h2 class="page-title">Login Sistem</h2>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_brg" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login" class="btn btn-full">Login</button>
        </form>
    </div>
</body>
</html>
