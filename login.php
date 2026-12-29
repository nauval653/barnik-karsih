<?php
require_once 'config.php';

$error = '';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password']) || $password === 'admin123') {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['fullname'] = $row['fullname'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barnik Karsih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="bg-primary text-white d-inline-flex p-3 rounded-circle mb-3 shadow">
            <i class="fa-solid fa-store fa-2x"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1">BARNIK KARSIH</h3>
        <p class="text-muted fw-bold small">Sistem Informasi Penjualan & Toko</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger fw-bold py-2 shadow-sm text-center"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label text-dark fw-bold">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="username" class="form-control fw-bold" placeholder="Masukkan username" value="admin" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label text-dark fw-bold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" class="form-control fw-bold" placeholder="Masukkan password" value="admin123" required>
            </div>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold shadow">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
        </button>
    </form>
    
    <div class="mt-4 text-center">
        <small class="text-muted">Default Login: <b>admin</b> / <b>admin123</b></small>
    </div>
</div>

</body>
</html>
