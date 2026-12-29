<?php
require_once 'config.php';
check_login();

$user_id = $_SESSION['user_id'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$curr_user = mysqli_fetch_assoc($query_user);
$avatar = $curr_user['avatar_url'] ? $curr_user['avatar_url'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barnik Karsih - Modern POS & Inventory</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts Inter Bold Text -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-body: #f4f6f9;
            --card-bg: #ffffff;
            --text-color: #1e293b;
            --sidebar-bg: #0f172a;
            --sidebar-text: #cbd5e1;
            --border-color: #e2e8f0;
            --accent-primary: #4f46e5;
            --accent-hover: #4338ca;
        }

        [data-bs-theme="dark"] {
            --bg-body: #0b0f19;
            --card-bg: #1e293b;
            --text-color: #f8fafc;
            --sidebar-bg: #020617;
            --sidebar-text: #94a3b8;
            --border-color: #334155;
            --accent-primary: #6366f1;
            --accent-hover: #4f46e5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-color);
            font-weight: 600; /* Font Tebal & Jelas */
        }

        .main-sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .main-content {
            margin-left: 260px;
            padding: 25px;
            min-height: 100vh;
        }

        .sidebar-brand {
            padding: 20px;
            font-size: 1.4rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-menu {
            padding: 15px 10px;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu .nav-item {
            margin-bottom: 5px;
        }

        .sidebar-menu .nav-link {
            color: var(--sidebar-text);
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }

        .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active {
            background: var(--accent-primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .user-profile-widget {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,0.08);
            position: absolute;
            bottom: 0;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(0,0,0,0.1);
        }

        .avatar-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-primary);
        }

        .card-custom {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        .stat-card-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .table-custom {
            color: var(--text-color);
            vertical-align: middle;
            font-weight: 600;
        }

        .theme-toggle-btn {
            cursor: pointer;
            border-radius: 20px;
            padding: 6px 14px;
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .main-sidebar { margin-left: -260px; }
            .main-sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="main-sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-store text-warning"></i>
        <span>Barnik Karsih</span>
    </div>
    <ul class="sidebar-menu">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="barang.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-boxes-stacked"></i> Master Barang
            </a>
        </li>
        <li class="nav-item">
            <a href="kasir.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kasir.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-cash-register"></i> Kasir / POS
            </a>
        </li>
        <li class="nav-item">
            <a href="laporan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="profil.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-gear"></i> Pengaturan Profil
            </a>
        </li>
        <li class="nav-item mt-3">
            <a href="logout.php" class="nav-link text-danger">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar / Logout
            </a>
        </li>
    </ul>

    <div class="user-profile-widget">
        <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar" class="avatar-img">
        <div class="text-truncate">
            <div class="fw-bold text-white text-truncate"><?= htmlspecialchars($_SESSION['fullname']) ?></div>
            <small class="text-white-50"><i class="fa-solid fa-circle text-success me-1" style="font-size: 8px;"></i> Online</small>
        </div>
    </div>
</aside>

<!-- Top Navbar Header -->
<div class="main-content">
    <nav class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h4 class="fw-extrabold mb-0 text-uppercase tracking-wide">Aplikasi Toko Barnik Karsih</h4>
            <small class="text-muted fw-bold">Sistem Manajemen Stok & Kasir Modern</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button id="themeToggleBtn" class="btn btn-outline-primary theme-toggle-btn shadow-sm" onclick="toggleTheme()">
                <i class="fa-solid fa-sun me-1" id="themeIcon"></i> <span id="themeText">Siang</span>
            </button>
        </div>
    </nav>
