<div class="sidebar p-3">
    <h3 class="text-center py-3 fw-bold">PerpusKu</h3>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'dashboard_user.php' ? 'bg-primary active' : '' ?>">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="data_buku.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'data_buku.php' ? 'bg-primary active' : '' ?>">
                <i class="fas fa-book me-2"></i> Data Buku
            </a>
        </li>
        <li class="nav-item">
            <a href="data_anggota.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'data_anggota.php' ? 'bg-primary active' : '' ?>">
                <i class="fas fa-users me-2"></i> Data Anggota
            </a>
        </li>
        <li class="nav-item">
            <a href="transaksi.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'bg-primary active' : '' ?>">
                <i class="fas fa-exchange-alt me-2"></i> Transaksi
            </a>
        </li>
        <li class="nav-item">
            <a href="ulasan.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'ulasan.php' ? 'bg-primary active' : '' ?>">
                <i class="fas fa-star me-2"></i> Ulasan Buku
            </a>
        </li>
        <hr>
        <li class="nav-item">
            <a href="logout.php" class="nav-link text-danger fw-bold">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>

<style>
    .sidebar {
        height: 100vh;
        background: #2c3e50;
        color: white;
        position: fixed;
        width: 260px;
        transition: all 0.3s;
    }

    .main-content {
        margin-left: 260px;
        padding: 30px;
        min-height: 100vh;
    }

    .nav-link {
        border-radius: 8px;
        margin-bottom: 8px;
        transition: 0.3s;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .nav-link.active {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
</style>