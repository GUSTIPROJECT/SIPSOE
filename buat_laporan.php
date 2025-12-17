<?php
require_once 'config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

$success = '';
$error = '';

// Ambil data sarana prasarana
$sarpras_list = $conn->query("
    SELECT s.*, l.nama_lokasi, k.nama_kategori 
    FROM sarana_prasarana s 
    JOIN lokasi l ON s.lokasi_id = l.lokasi_id
    JOIN kategori_sarpras k ON s.kategori_id = k.kategori_id
    ORDER BY s.nama_sarpras
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sarpras_id = (int)$_POST['sarpras_id'];
    $judul = sanitize($_POST['judul_laporan']);
    $deskripsi = sanitize($_POST['deskripsi_kerusakan']);
    $tingkat = sanitize($_POST['tingkat_kerusakan']);
    $user_id = $_SESSION['user_id'];
    
    // Handle upload foto (optional)
    $foto = null;
    if (isset($_FILES['foto_kerusakan']) && $_FILES['foto_kerusakan']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto_kerusakan']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            $upload_path = 'uploads/' . $new_name;
            
            if (move_uploaded_file($_FILES['foto_kerusakan']['tmp_name'], $upload_path)) {
                $foto = $new_name;
            }
        }
    }
    
    if (empty($sarpras_id) || empty($judul) || empty($deskripsi) || empty($tingkat)) {
        $error = "Semua field wajib diisi!";
    } else {
        $sql = "INSERT INTO laporan_kerusakan (sarpras_id, user_id, judul_laporan, deskripsi_kerusakan, tingkat_kerusakan, foto_kerusakan, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $db->query($sql, [$sarpras_id, $user_id, $judul, $deskripsi, $tingkat, $foto]);
        
        if ($stmt) {
            // Update kondisi sarpras jika perlu
            $update_kondisi = "UPDATE sarana_prasarana SET kondisi = 
                CASE 
                    WHEN ? = 'berat' THEN 'rusak_berat'
                    WHEN ? = 'sedang' THEN 'rusak_ringan'
                    ELSE kondisi
                END
                WHERE sarpras_id = ?";
            $db->query($update_kondisi, [$tingkat, $tingkat, $sarpras_id]);
            
            $success = "Laporan berhasil dikirim! Petugas akan segera menindaklanjuti.";
            
            // Reset form
            $_POST = [];
        } else {
            $error = "Gagal mengirim laporan. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - Sipsoe</title>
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
            max-width: 800px;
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
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .file-info {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-school"></i> SIPSOE</h1>
        <div style="color: white;">
            <i class="fas fa-user-circle"></i> <?= $_SESSION['nama'] ?>
            <a href="logout.php" style="color: white; margin-left: 15px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="sidebar">
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="sarpras.php"><i class="fas fa-building"></i> Data Sarpras</a>
        <a href="laporan.php"><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</a>
        <a href="buat_laporan.php" class="active"><i class="fas fa-plus-circle"></i> Buat Laporan</a>
    </div>
    
    <div class="main-content">
        <div class="card">
            <h2 style="margin-bottom: 20px;"><i class="fas fa-file-alt"></i> Buat Laporan Kerusakan</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="sarpras_id">Pilih Sarana/Prasarana *</label>
                    <select name="sarpras_id" id="sarpras_id" required>
                        <option value="">-- Pilih Sarpras --</option>
                        <?php while ($row = $sarpras_list->fetch_assoc()): ?>
                            <option value="<?= $row['sarpras_id'] ?>">
                                <?= $row['nama_sarpras'] ?> - <?= $row['nama_lokasi'] ?> (<?= $row['nama_kategori'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="judul_laporan">Judul Laporan *</label>
                    <input type="text" id="judul_laporan" name="judul_laporan" 
                           placeholder="Contoh: Pintu kelas rusak" required>
                </div>
                
                <div class="form-group">
                    <label for="tingkat_kerusakan">Tingkat Kerusakan *</label>
                    <select name="tingkat_kerusakan" id="tingkat_kerusakan" required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="ringan">Ringan (Tidak mengganggu aktivitas)</option>
                        <option value="sedang">Sedang (Sedikit mengganggu)</option>
                        <option value="berat">Berat (Tidak dapat digunakan)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi_kerusakan">Deskripsi Kerusakan *</label>
                    <textarea id="deskripsi_kerusakan" name="deskripsi_kerusakan" 
                              placeholder="Jelaskan kondisi kerusakan secara detail..." 
                              required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="foto_kerusakan">Foto Kerusakan (Opsional)</label>
                    <input type="file" id="foto_kerusakan" name="foto_kerusakan" accept="image/*">
                    <div class="file-info">
                        <i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF (Max 5MB)
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Laporan
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>