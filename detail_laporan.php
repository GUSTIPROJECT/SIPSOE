<?php
require_once 'config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

$laporan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($laporan_id == 0) {
    header("Location: laporan.php");
    exit();
}

// Ambil detail laporan
$query = "
    SELECT l.*, s.nama_sarpras, s.kode_sarpras, u.nama_lengkap, u.kelas, 
           lok.nama_lokasi, lok.gedung, lok.lantai, k.nama_kategori,
           pet.nama_lengkap as nama_petugas
    FROM laporan_kerusakan l
    JOIN sarana_prasarana s ON l.sarpras_id = s.sarpras_id
    JOIN users u ON l.user_id = u.user_id
    JOIN lokasi lok ON s.lokasi_id = lok.lokasi_id
    JOIN kategori_sarpras k ON s.kategori_id = k.kategori_id
    LEFT JOIN users pet ON l.petugas_id = pet.user_id
    WHERE l.laporan_id = ?
";

$stmt = $db->query($query, [$laporan_id]);
$laporan = $stmt->get_result()->fetch_assoc();

if (!$laporan) {
    header("Location: laporan.php");
    exit();
}

// Handle update status (untuk admin/petugas)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas')) {
    $status_baru = sanitize($_POST['status']);
    $catatan = sanitize($_POST['catatan_petugas']);
    
    $update = "UPDATE laporan_kerusakan 
               SET status = ?, catatan_petugas = ?, petugas_id = ?, tanggal_ditangani = NOW() 
               WHERE laporan_id = ?";
    $db->query($update, [$status_baru, $catatan, $_SESSION['user_id'], $laporan_id]);
    
    header("Location: detail_laporan.php?id=" . $laporan_id . "&success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - Sipsoe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 24px; }
        .sidebar {
            width: 250px;
            background: white;
            height: calc(100vh - 60px);
            position: fixed;
            left: 0;
            top: 60px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #667eea;
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-diproses { background: #cce5ff; color: #004085; }
        .badge-selesai { background: #d4edda; color: #155724; }
        .badge-ditolak { background: #f8d7da; color: #721c24; }
        .badge-ringan { background: #d1ecf1; color: #0c5460; }
        .badge-sedang { background: #fff3cd; color: #856404; }
        .badge-berat { background: #f8d7da; color: #721c24; }
        .foto-kerusakan {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: #667eea; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-school"></i> SIPSOE</h1>
        <div style="color: white;">
            <i class="fas fa-user-circle"></i> <?= $_SESSION['nama'] ?> (<?= ucfirst($_SESSION['role']) ?>)
            <a href="logout.php" style="color: white; margin-left: 15px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="sidebar">
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="sarpras.php"><i class="fas fa-building"></i> Data Sarpras</a>
        <a href="laporan.php" class="active"><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</a>
        <?php if ($_SESSION['role'] == 'siswa'): ?>
            <a href="buat_laporan.php"><i class="fas fa-plus-circle"></i> Buat Laporan</a>
        <?php endif; ?>
    </div>
    
    <div class="main-content">
        <div style="margin-bottom: 20px;">
            <a href="laporan.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert">
                <i class="fas fa-check-circle"></i> Status laporan berhasil diupdate!
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;">
                <i class="fas fa-file-alt"></i> Detail Laporan Kerusakan
            </h2>
            
            <div class="detail-grid">
                <div class="detail-label">ID Laporan:</div>
                <div class="detail-value"><strong>#<?= $laporan['laporan_id'] ?></strong></div>
                
                <div class="detail-label">Tanggal Laporan:</div>
                <div class="detail-value"><?= date('d F Y, H:i', strtotime($laporan['tanggal_laporan'])) ?> WIB</div>
                
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $laporan['status'] ?>">
                        <?= ucfirst($laporan['status']) ?>
                    </span>
                </div>
                
                <div class="detail-label">Tingkat Kerusakan:</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $laporan['tingkat_kerusakan'] ?>">
                        <?= ucfirst($laporan['tingkat_kerusakan']) ?>
                    </span>
                </div>
            </div>
            
            <hr style="margin: 30px 0; border: 1px solid #eee;">
            
            <h3 style="margin-bottom: 15px;">📍 Informasi Sarana/Prasarana</h3>
            <div class="detail-grid">
                <div class="detail-label">Kode Sarpras:</div>
                <div class="detail-value"><strong><?= $laporan['kode_sarpras'] ?></strong></div>
                
                <div class="detail-label">Nama Sarpras:</div>
                <div class="detail-value"><?= $laporan['nama_sarpras'] ?></div>
                
                <div class="detail-label">Kategori:</div>
                <div class="detail-value"><?= $laporan['nama_kategori'] ?></div>
                
                <div class="detail-label">Lokasi:</div>
                <div class="detail-value">
                    <?= $laporan['nama_lokasi'] ?><br>
                    <small><?= $laporan['gedung'] ?>, <?= $laporan['lantai'] ?></small>
                </div>
            </div>
            
            <hr style="margin: 30px 0; border: 1px solid #eee;">
            
            <h3 style="margin-bottom: 15px;">👤 Informasi Pelapor</h3>
            <div class="detail-grid">
                <div class="detail-label">Nama Pelapor:</div>
                <div class="detail-value"><?= $laporan['nama_lengkap'] ?></div>
                
                <?php if ($laporan['kelas']): ?>
                <div class="detail-label">Kelas:</div>
                <div class="detail-value"><?= $laporan['kelas'] ?></div>
                <?php endif; ?>
            </div>
            
            <hr style="margin: 30px 0; border: 1px solid #eee;">
            
            <h3 style="margin-bottom: 15px;">📝 Detail Kerusakan</h3>
            <div class="detail-grid">
                <div class="detail-label">Judul Laporan:</div>
                <div class="detail-value"><strong><?= $laporan['judul_laporan'] ?></strong></div>
                
                <div class="detail-label">Deskripsi:</div>
                <div class="detail-value"><?= nl2br($laporan['deskripsi_kerusakan']) ?></div>
                
                <?php if ($laporan['foto_kerusakan']): ?>
                <div class="detail-label">Foto Kerusakan:</div>
                <div class="detail-value">
                    <img src="uploads/<?= $laporan['foto_kerusakan'] ?>" alt="Foto Kerusakan" class="foto-kerusakan">
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($laporan['catatan_petugas']): ?>
            <hr style="margin: 30px 0; border: 1px solid #eee;">
            <h3 style="margin-bottom: 15px;">🔧 Catatan Petugas</h3>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <?= nl2br($laporan['catatan_petugas']) ?>
                <?php if ($laporan['nama_petugas']): ?>
                    <br><br>
                    <small><strong>Ditangani oleh:</strong> <?= $laporan['nama_petugas'] ?></small>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas'): ?>
        <div class="card">
            <h3 style="margin-bottom: 20px;">⚙️ Update Status Laporan</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="status">Status Laporan *</label>
                    <select name="status" id="status" required>
                        <option value="pending" <?= $laporan['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="diproses" <?= $laporan['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="selesai" <?= $laporan['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="ditolak" <?= $laporan['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="catatan_petugas">Catatan Petugas</label>
                    <textarea name="catatan_petugas" id="catatan_petugas" placeholder="Tambahkan catatan tindakan yang dilakukan..."><?= $laporan['catatan_petugas'] ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $db->close(); ?>