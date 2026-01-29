<?php 
include 'config.php'; 
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

if(isset($_POST['tambah'])){
    $nim = $_POST['nim']; $nama = $_POST['nama']; $telp = $_POST['telp'];
    mysqli_query($conn, "INSERT INTO anggota (nim_nis, nama, telepon) VALUES ('$nim', '$nama', '$telp')");
    header("Location: anggota.php");
}

// Helper Inisial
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
    <title>Data Anggota - LibApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #0f172a;
            --bg-body: #f1f5f9;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* SIDEBAR (Konsisten dengan halaman lain) */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--dark-navy) 0%, #1e293b 100%);
            padding: 25px 20px;
            position: fixed;
            width: 260px;
            z-index: 1000;
        }

        .brand-logo {
            color: white; font-size: 24px; font-weight: 800;
            margin-bottom: 30px; display: flex; align-items: center; gap: 10px;
        }

        .nav-link {
            color: #94a3b8; padding: 12px 15px; border-radius: 12px;
            margin-bottom: 8px; transition: 0.3s; display: flex; align-items: center;
            text-decoration: none;
        }

        .nav-link:hover { background: rgba(255, 255, 255, 0.05); color: white; }
        .nav-link.active {
            background: var(--primary-blue); color: white;
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
        }

        /* MAIN CONTENT */
        .main-content { margin-left: 260px; padding: 40px; }

        .card-custom {
            background: white; border: none; border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02); overflow: hidden;
        }

        .form-control {
            border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px;
        }

        .form-control:focus {
            border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* AVATAR & TABLE */
        .avatar-ui {
            width: 40px; height: 40px;
            background: #dbeafe; color: #1e40af;
            border-radius: 12px; display: flex;
            align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px;
        }

        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1px; padding: 15px 20px; border: none;
        }

        .table td { padding: 15px 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .btn-action {
            width: 35px; height: 35px; display: inline-flex;
            align-items: center; justify-content: center; border-radius: 10px;
            transition: 0.2s;
        }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar span { display: none; }
            .main-content { margin-left: 80px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand-logo px-2">
        <i class="bi bi-layers-half text-primary"></i>
        <span>LibAdmin</span>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> <span>Dashboard</span></a>
        <a class="nav-link" href="buku.php"><i class="bi bi-book-half me-3"></i> <span>Koleksi Buku</span></a>
        <a class="nav-link active" href="anggota.php"><i class="bi bi-person-hearts me-3"></i> <span>Anggota</span></a>
        <a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right me-3"></i> <span>Sirkulasi</span></a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-800 mb-0 text-dark">Data Anggota</h3>
            <p class="text-muted small">Kelola keanggotaan perpustakaan Anda.</p>
        </div>
        <div class="text-end">
            <h5 class="fw-800 text-primary mb-0"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM anggota")); ?></h5>
            <span class="text-muted small fw-600">Total Member</span>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                        <i class="bi bi-person-plus-fill text-primary fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Member Baru</h5>
                </div>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="small fw-600 text-muted mb-1">NIM / NIS</label>
                        <input type="text" name="nim" class="form-control" placeholder="ID Unik Anggota" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-600 text-muted mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Sesuai Kartu" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-600 text-muted mb-1">Nomor Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-telephone text-muted"></i></span>
                            <input type="text" name="telp" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="08xxx...">
                        </div>
                    </div>
                    <button name="tambah" class="btn btn-primary w-100 py-3 fw-bold rounded-4 shadow-sm">
                        Daftarkan Sekarang
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Profil Anggota</th>
                                <th>NIM / NIS</th>
                                <th>Kontak</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $res = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama ASC");
                            while($r = mysqli_fetch_assoc($res)){
                                $init = getInitials($r['nama']);
                                echo "<tr>
                                    <td>
                                        <div class='d-flex align-items-center gap-3'>
                                            <div class='avatar-ui'>{$init}</div>
                                            <div class='fw-bold text-dark'>{$r['nama']}</div>
                                        </div>
                                    </td>
                                    <td><code class='small fw-bold text-primary bg-primary bg-opacity-10 p-1 px-2 rounded'>{$r['nim_nis']}</code></td>
                                    <td>
                                        <div class='small text-muted'><i class='bi bi-phone me-1'></i>{$r['telepon']}</div>
                                    </td>
                                    <td class='text-center'>
                                        <a href='hapus.php?id_a={$r['id']}' class='btn-action btn-outline-danger btn' onclick='return confirm(\"Hapus anggota ini?\")'>
                                            <i class='bi bi-trash3'></i>
                                        </a>
                                    </td>
                                </tr>";
                            }
                            ?>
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