<?php 
include 'config.php'; 
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

if(isset($_POST['tambah'])){
    $judul = $_POST['judul']; $pengarang = $_POST['pengarang']; $kategori = $_POST['kategori'];
    mysqli_query($conn, "INSERT INTO buku (judul, pengarang, kategori, status) VALUES ('$judul', '$pengarang', '$kategori', 'Tersedia')");
    header("Location: buku.php");
}

if(isset($_POST['update'])){
    $id = $_POST['id']; $judul = $_POST['judul']; $pengarang = $_POST['pengarang']; $kategori = $_POST['kategori'];
    mysqli_query($conn, "UPDATE buku SET judul='$judul', pengarang='$pengarang', kategori='$kategori' WHERE id='$id'");
    header("Location: buku.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koleksi Buku - LibApp</title>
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

        /* Sidebar agar sama dengan Index */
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

        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.1); color: #3b82f6;
        }

        .nav-link.active {
            background: var(--primary-blue); color: white;
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
        }

        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; }

        .card-custom {
            background: white; border: none; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02); overflow: hidden;
        }

        .form-control, .form-select {
            border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 15px;
        }

        .form-control:focus {
            border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-primary {
            background: var(--primary-blue); border: none; border-radius: 12px;
            padding: 10px; font-weight: 600; transition: 0.3s;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3); }

        .table thead th {
            background: #f8fafc; color: #64748b; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1px; padding: 15px 20px; border: none;
        }

        .table td { padding: 15px 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .badge-status {
            padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700;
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
        <a class="nav-link active" href="buku.php"><i class="bi bi-book-half me-3"></i> <span>Koleksi Buku</span></a>
        <a class="nav-link" href="anggota.php"><i class="bi bi-person-hearts me-3"></i> <span>Anggota</span></a>
        <a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right me-3"></i> <span>Sirkulasi</span></a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-800 mb-0">Manajemen Buku</h3>
            <p class="text-muted small">Tambah, edit, atau hapus koleksi buku perpustakaan.</p>
        </div>
        <div class="badge bg-white text-primary border p-2 px-3 rounded-pill shadow-sm">
            <i class="bi bi-journal-bookmark me-2"></i> Total: <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM buku")); ?> Buku
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Buku</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label class="small fw-600 text-muted mb-1">Judul Buku</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul..." required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-600 text-muted mb-1">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" placeholder="Nama penulis...">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-600 text-muted mb-1">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Novel">Novel</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Teknologi">Teknologi</option>
                        </select>
                    </div>
                    <button name="tambah" class="btn btn-primary w-100">
                        <i class="bi bi-save me-2"></i>Simpan Buku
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
                                <th>Informasi Buku</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $res = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
                            while($r = mysqli_fetch_assoc($res)){
                                $badgeClass = ($r['status']=='Tersedia') ? 'bg-success' : 'bg-danger';
                                echo "<tr>
                                    <td>
                                        <div class='fw-bold text-dark'>{$r['judul']}</div>
                                        <div class='text-muted' style='font-size: 12px;'>{$r['pengarang']}</div>
                                    </td>
                                    <td><span class='text-secondary small'>{$r['kategori']}</span></td>
                                    <td><span class='badge badge-status $badgeClass'>{$r['status']}</span></td>
                                    <td class='text-center'>
                                        <a href='hapus.php?id_b={$r['id']}' class='btn btn-sm btn-outline-danger border-0' onclick='return confirm(\"Hapus buku ini?\")'>
                                            <i class='bi bi-trash3-fill'></i>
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