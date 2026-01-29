<?php 
include 'config.php'; 
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// LOGIC PHP - Ambil Data
$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM buku"))['t'];
$buku_dipinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM peminjaman WHERE status='Dipinjam'"))['t'];
$total_denda = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as t FROM peminjaman"))['t'];

// Helper inisial nama
function getInitials($name){
    $words = explode(" ", $name);
    $acronym = "";
    foreach ($words as $w) {
        if(!empty($w)) $acronym .= $w[0];
    }
    return strtoupper(substr($acronym, 0, 2));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LibApp - Blue Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-blue: #3b82f6;    /* Biru Cerah */
            --dark-navy: #0f172a;       /* Navy Gelap (Sidebar) */
            --accent-sky: #0ea5e9;      /* Biru Langit */
            --bg-body: #f1f5f9;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Efek Glow di Background */
        .bg-glow-blue {
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, rgba(255,255,255,0) 70%);
            top: -150px;
            right: -150px;
            z-index: -1;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--dark-navy) 0%, #1e293b 100%);
            padding: 25px 20px;
            position: fixed;
            width: 280px;
            z-index: 1000;
            box-shadow: 10px 0 40px rgba(0,0,0,0.1);
        }

        .brand-logo {
            color: white;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 10px;
        }

        .brand-logo i { color: var(--primary-blue); }

        .nav-link {
            color: #94a3b8;
            padding: 15px 20px;
            border-radius: 16px;
            margin-bottom: 10px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.05);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-sky) 100%);
            color: white;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
            font-weight: 600;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 280px;
            padding: 40px;
        }

        /* WELCOME BANNER BLUE */
        .welcome-banner {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 30px;
            padding: 45px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(30, 58, 138, 0.2);
            margin-bottom: 40px;
        }

        .welcome-banner::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -100px;
            right: -50px;
        }

        .action-btn {
            background: white;
            border: none;
            padding: 12px 24px;
            border-radius: 15px;
            font-weight: 700;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            transition: 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .bg-blue-soft { background: #eff6ff; color: #3b82f6; }
        .bg-indigo-soft { background: #eef2ff; color: #6366f1; }
        .bg-pink-soft { background: #fff1f2; color: #f43f5e; }

        /* TABLE */
        .table-card-custom {
            background: white;
            border-radius: 30px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        }

        .avatar-blue {
            width: 45px;
            height: 45px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .status-dipinjam { background: #fff7ed; color: #c2410c; }
        .status-kembali { background: #dcfce7; color: #15803d; }

        @media (max-width: 992px) {
            .sidebar { width: 100px; }
            .sidebar span, .brand-logo span { display: none; }
            .main-content { margin-left: 100px; }
        }
    </style>
</head>
<body>

    <div class="bg-glow-blue"></div>

    <div class="sidebar d-flex flex-column">
        <div class="brand-logo">
            <i class="bi bi-layers-half"></i>
            <span>LibAdmin</span>
        </div>
        
        <nav class="nav flex-column h-100">
            <a class="nav-link active" href="index.php">
                <i class="bi bi-grid-fill me-3"></i>
                <span>Beranda Utama</span>
            </a>
            <a class="nav-link" href="buku.php">
                <i class="bi bi-book-half me-3"></i>
                <span>Manajemen Buku</span>
            </a>
            <a class="nav-link" href="anggota.php">
                <i class="bi bi-person-hearts me-3"></i>
                <span>Data Anggota</span>
            </a>
            <a class="nav-link" href="peminjaman.php">
                <i class="bi bi-arrow-left-right me-3"></i>
                <span>Sirkulasi</span>
            </a>

            <a class="nav-link text-danger mt-auto" href="logout.php">
                <i class="bi bi-power me-3"></i>
                <span>Keluar</span>
            </a>
        </nav>
    </div>

    <div class="main-content">
        
        <div class="welcome-banner d-flex justify-content-between align-items-center">
            <div style="z-index: 1;">
                <h1 class="fw-800 mb-2">Pantau Perpus Lebih Mudah! 🚀</h1>
                <p class="opacity-75 mb-4">Sistem sedang berjalan optimal. Kelola data dengan satu klik.</p>
                <div class="d-flex gap-3">
                    <button class="action-btn" onclick="location.href='buku.php'">
                        <i class="bi bi-plus-lg"></i> Tambah Buku
                    </button>
                    <button class="action-btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.4);" onclick="location.href='peminjaman.php'">
                        Cek Laporan
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-blue-soft">
                        <i class="bi bi-bookmarks-fill"></i>
                    </div>
                    <div class="text-muted small fw-700 mb-1">TOTAL BUKU</div>
                    <h2 class="fw-800 mb-0"><?= number_format($total_buku) ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-indigo-soft">
                        <i class="bi bi-send-fill"></i>
                    </div>
                    <div class="text-muted small fw-700 mb-1">DIPINJAM</div>
                    <h2 class="fw-800 mb-0"><?= number_format($buku_dipinjam) ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-pink-soft">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="text-muted small fw-700 mb-1">KAS DENDA</div>
                    <h2 class="fw-800 mb-0 text-danger">Rp <?= number_format($total_denda) ?></h2>
                </div>
            </div>
        </div>

        <div class="table-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-800 mb-0">Update Sirkulasi</h4>
                <a href="peminjaman.php" class="text-decoration-none fw-700 small">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-muted small">
                        <tr>
                            <th>ANGGOTA</th>
                            <th>BUKU</th>
                            <th>STATUS</th>
                            <th>ID PINJAM</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn,"SELECT p.*, a.nama as a_nama, b.judul 
                                  FROM peminjaman p
                                  JOIN anggota a ON p.id_anggota = a.id
                                  JOIN buku b ON p.id_buku = b.id
                                  ORDER BY p.id DESC LIMIT 5");
                        
                        while($row = mysqli_fetch_assoc($res)){
                            $statusStyle = ($row['status'] == 'Dipinjam') ? 'status-dipinjam' : 'status-kembali';
                            $init = getInitials($row['a_nama']);
                            echo "
                            <tr>
                                <td>
                                    <div class='d-flex align-items-center gap-3'>
                                        <div class='avatar-blue'>{$init}</div>
                                        <div class='fw-bold small'>{$row['a_nama']}</div>
                                    </div>
                                </td>
                                <td><div class='text-muted small fw-600'>{$row['judul']}</div></td>
                                <td><span class='status-badge {$statusStyle}'>{$row['status']}</span></td>
                                <td class='text-muted small'>#{$row['id']}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>