<?php
session_start();

// 1. Proteksi Halaman
// Jika tidak ada session login atau role-nya bukan admin, lempar balik ke login.php
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'db/Koneksi.php';
// 1. Hitung Total Buku dari tabel buku
$queryBuku = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku");
$dataBuku = mysqli_fetch_assoc($queryBuku);
$totalBuku = $dataBuku['total'];

// 2. Hitung Total Anggota dari tabel users
$queryUser = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$dataUser = mysqli_fetch_assoc($queryUser);
$totalUser = $dataUser['total'];

// 3. Hitung Buku yang Sedang Dipinjam (status 'dipinjam')
// Sesuaikan nama tabel dan kolom status di database kamu
$queryPinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status = 'dipinjam'");
$dataPinjam = mysqli_fetch_assoc($queryPinjam);
$totalPinjam = $dataPinjam['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PerpusKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar Styling */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #2c3e50;
            padding-top: 20px;
            color: white;
            z-index: 1000;
        }

        .sidebar h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .sidebar a {
            padding: 12px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #bdc3c7;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #34495e;
            color: white;
            padding-left: 35px;
        }

        .sidebar a.active {
            background-color: #3498db;
            color: white;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .welcome-box {
            background: white;
            border-radius: 15px;
            padding: 25px;
            border-left: 5px solid #3498db;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .bg-books {
            background: linear-gradient(45deg, #1abc9c, #2ecc71);
        }

        .bg-users {
            background: linear-gradient(45deg, #3498db, #2980b9);
        }

        .bg-pending {
            background: linear-gradient(45deg, #e67e22, #f39c12);
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4><i class="fas fa-book-reader me-2"></i>PerpusKu</h4>
        <hr>
        <a href="dashboard.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="data_buku.php"><i class="fas fa-book me-2"></i> Data Buku</a>
        <a href="data_anggota.php"><i class="fas fa-users me-2"></i> Data Anggota</a>
        <a href="peminjaman.php"><i class="fas fa-exchange-alt me-2"></i> Transaksi</a>
        <a href="laporan.php"><i class="fas fa-file-alt me-2"></i> Laporan</a>
        <hr>
        <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-transparent mb-4">
            <div class="container-fluid">
                <span class="navbar-brand fw-bold">Administrator Panel</span>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="welcome-box mb-4">
                <h4 class="fw-bold mb-1">Selamat Datang, <?php echo $_SESSION['username']; ?>!</h4>
                <p class="text-muted mb-0">Anda sedang mengelola sistem perpustakaan digital hari ini.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card bg-books">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Total Buku</h6>
                                <h2 class="fw-bold mb-0">1,240</h2>
                            </div>
                            <i class="fas fa-book fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-users">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Total Anggota</h6>
                                <h2 class="fw-bold mb-0">452</h2>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-pending">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Sedang Dipinjam</h6>
                                <h2 class="fw-bold mb-0">87</h2>
                            </div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-5 border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Aktivitas Peminjaman Terakhir</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Anggota</th>
                                    <th>Judul Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#TRX-001</td>
                                    <td>Budi Santoso</td>
                                    <td>Pemrograman PHP Modern</td>
                                    <td>13 Feb 2026</td>
                                    <td><span class="badge bg-warning">Dipinjam</span></td>
                                </tr>
                                <tr>
                                    <td>#TRX-002</td>
                                    <td>Siti Aminah</td>
                                    <td>Laskar Pelangi</td>
                                    <td>12 Feb 2026</td>
                                    <td><span class="badge bg-success">Kembali</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>