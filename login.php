<?php
session_start();
include 'db/Koneksi.php';

if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = mysqli_real_escape_string($koneksi, $_POST['password']);

    // --- 1. CEK KE TABEL LOGIN (ADMIN) ---
    // Menggunakan nama kolom asli admin (username & password)
    $qAdmin = mysqli_query($koneksi, "SELECT * FROM login WHERE username = '$u' AND password = '$p'");

    if (mysqli_num_rows($qAdmin) === 1) {
        $dataAdmin = mysqli_fetch_assoc($qAdmin);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $dataAdmin['username']; // Ambil dari kolom 'username'
        $_SESSION['role'] = 'admin';
        header("Location: dashboard.php");
        exit;
    }

    // --- 2. CEK KE TABEL USERS (ANGGOTA) ---
    // Menggunakan nama kolom baru yang kamu minta (username_user & password_user)
    $qUser = mysqli_query($koneksi, "SELECT * FROM users WHERE username_user = '$u' AND password_user = '$p'");

    if (mysqli_num_rows($qUser) === 1) {
        $dataUser = mysqli_fetch_assoc($qUser);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $dataUser['username_user']; // Ambil dari kolom 'username_user'
        $_SESSION['role'] = 'user';
        header("Location: dashboard_user.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | PerpusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #2c3e50;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            width: 380px;
            border-radius: 15px;
            padding: 30px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-primary {
            background: #3498db;
            border: none;
            padding: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="card shadow">
        <h3 class="text-center fw-bold mb-4">LOGIN</h3>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger py-2 small text-center"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">MASUK</button>
        </form>
    </div>
</body>

</html>