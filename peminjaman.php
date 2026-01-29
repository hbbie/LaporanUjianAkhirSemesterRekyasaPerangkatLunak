<?php 
include 'config.php'; 
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// LOGIKA 1: PROSES PINJAM BUKU
if(isset($_POST['pinjam'])){
    $id_b = $_POST['id_buku']; 
    $id_a = $_POST['id_anggota'];
    $tgl_p = date('Y-m-d'); 
    $tgl_k = $_POST['tgl_kembali'];

    // Insert ke tabel peminjaman
    mysqli_query($conn, "INSERT INTO peminjaman (id_buku, id_anggota, tgl_pinjam, tgl_kembali, status) 
                        VALUES ('$id_b', '$id_a', '$tgl_p', '$tgl_k', 'Dipinjam')");
    
    // Update status buku jadi Dipinjam agar tidak bisa dipinjam orang lain
    mysqli_query($conn, "UPDATE buku SET status = 'Dipinjam' WHERE id = '$id_b'");
    header("Location: peminjaman.php?status=success");
}

// LOGIKA 2: PROSES PENGEMBALIAN & HITUNG DENDA
if(isset($_GET['kembalikan'])){
    $id_p = $_GET['id_p']; 
    $id_b = $_GET['id_b'];
    $hari_ini = date('Y-m-d');
    
    $q = mysqli_query($conn, "SELECT tgl_kembali FROM peminjaman WHERE id = '$id_p'");
    $data = mysqli_fetch_assoc($q);
    
    $denda = 0;
    // Jika hari ini melewati tanggal seharusnya kembali
    if($hari_ini > $data['tgl_kembali']){
        $selisih = (strtotime($hari_ini) - strtotime($data['tgl_kembali'])) / 86400;
        $denda = $selisih * 2000; // Contoh denda Rp 2.000 per hari
    }

    mysqli_query($conn, "UPDATE peminjaman SET status = 'Selesai', denda = '$denda' WHERE id = '$id_p'");
    mysqli_query($conn, "UPDATE buku SET status = 'Tersedia' WHERE id = '$id_b'");
    header("Location: peminjaman.php?kembali_status=success");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sirkulasi Buku - LIB-PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; }
        .glass-card { background: white; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-gacor { background: linear-gradient(45deg, #4361ee, #4cc9f0); border: none; border-radius: 12px; color: white; font-weight: bold; }
        .badge-status { border-radius: 8px; padding: 6px 12px; }
    </style>
</head>
<body class="p-4">

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Sirkulasi Buku</h2>
            <p class="text-muted">Kelola peminjaman dan pengembalian buku</p>
        </div>
        <a href="index.php" class="btn btn-light border shadow-sm rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card glass-card p-4">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-plus-circle me-2"></i>Pinjamkan Buku</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Buku</label>
                        <select name="id_buku" class="form-select border-0 bg-light py-3" required>
                            <option value="">-- Pilih Buku Tersedia --</option>
                            <?php 
                            $buku = mysqli_query($conn, "SELECT * FROM buku WHERE status='Tersedia'");
                            while($b = mysqli_fetch_assoc($buku)) echo "<option value='{$b['id']}'>{$b['judul']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Peminjam (Anggota)</label>
                        <select name="id_anggota" class="form-select border-0 bg-light py-3" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php 
                            $anggota = mysqli_query($conn, "SELECT * FROM anggota");
                            while($a = mysqli_fetch_assoc($anggota)) echo "<option value='{$a['id']}'>{$a['nama']} ({$a['nim_nis']})</option>";
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Batas Pengembalian</label>
                        <input type="date" name="tgl_kembali" class="form-control border-0 bg-light py-3" required>
                    </div>
                    <button name="pinjam" class="btn btn-gacor w-100 py-3 shadow">
                        PROSES PINJAMAN <i class="fa-solid fa-paper-plane ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card glass-card">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h5 class="fw-bold"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i>Buku Sedang Keluar</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Judul Buku</th>
                                    <th>Batas Kembali</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sirkulasi = mysqli_query($conn, "SELECT p.*, b.judul, a.nama FROM peminjaman p 
                                                                 JOIN buku b ON p.id_buku=b.id 
                                                                 JOIN anggota a ON p.id_anggota=a.id 
                                                                 WHERE p.status='Dipinjam' ORDER BY p.id DESC");
                                if(mysqli_num_rows($sirkulasi) == 0) echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Tidak ada peminjaman aktif.</td></tr>";
                                
                                while($row = mysqli_fetch_assoc($sirkulasi)) {
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= $row['nama'] ?></div>
                                        <small class="text-muted">#INV-<?= $row['id'] ?></small>
                                    </td>
                                    <td><?= $row['judul'] ?></td>
                                    <td>
                                        <span class="badge bg-light text-danger border border-danger-subtle badge-status">
                                            <i class="fa-solid fa-calendar-day me-1"></i> <?= $row['tgl_kembali'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="peminjaman.php?kembalikan=1&id_p=<?= $row['id'] ?>&id_b=<?= $row['id_buku'] ?>" 
                                           class="btn btn-success btn-sm rounded-pill px-3 fw-bold"
                                           onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                            Kembalikan
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>