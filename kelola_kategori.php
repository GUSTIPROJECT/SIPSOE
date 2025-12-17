<?php
require_once 'config.php';
requireLogin();
checkRole(['admin']);

$db = new Database();
$conn = $db->getConnection();

$success = '';

// Handle Tambah/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori_id = isset($_POST['kategori_id']) ? (int)$_POST['kategori_id'] : 0;
    $nama = sanitize($_POST['nama_kategori']);
    $deskripsi = sanitize($_POST['deskripsi']);
    
    if ($kategori_id > 0) {
        $sql = "UPDATE kategori_sarpras SET nama_kategori=?, deskripsi=? WHERE kategori_id=?";
        $db->query($sql, [$nama, $deskripsi, $kategori_id]);
        $success = "Kategori berhasil diupdate!";
    } else {
        $sql = "INSERT INTO kategori_sarpras (nama_kategori, deskripsi) VALUES (?, ?)";
        $db->query($sql, [$nama, $deskripsi]);
        $success = "Kategori berhasil ditambahkan!";
    }
}

// Handle Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM kategori_sarpras WHERE kategori_id = $id");
    $success = "Kategori berhasil dihapus!";
}

// Edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM kategori_sarpras WHERE kategori_id = $id");
    $edit_data = $result->fetch_assoc();
}

$kategori = $conn->query("SELECT * FROM kategori_sarpras ORDER BY kategori_id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Sipsoe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #f5f6fa; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 24px; }
        .sidebar { width: 250px; background: white; height: calc(100vh - 60px); position: fixed; left: 0; top: 60px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); overflow-y: auto; }
        .sidebar a { display: flex; align-items: center; gap: 15px; padding: 15px 20px; color: #333; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #667eea; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { min-height: 80px; resize: vertical; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background: #f8f9fa; font-weight: 600; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-primary { background: #667eea; color: white; }
        .alert-success { padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #d4edda; color: #155724; }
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
        <a href="kelola_sarpras.php"><i class="fas fa-cog"></i> Kelola Sarpras</a>
        <a href="kelola_kategori.php" class="active"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="kelola_lokasi.php"><i class="fas fa-map-marker-alt"></i> Kelola Lokasi</a>
        <a href="kelola_user.php"><i class="fas fa-users"></i> Kelola User</a>
    </div>
    
    <div class="main-content">
        <?php if ($success): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;">
                <i class="fas fa-<?= $edit_data ? 'edit' : 'plus' ?>"></i> 
                <?= $edit_data ? 'Edit' : 'Tambah' ?> Kategori
            </h2>
            
            <form method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="kategori_id" value="<?= $edit_data['kategori_id'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Nama Kategori *</label>
                    <input type="text" name="nama_kategori" value="<?= $edit_data['nama_kategori'] ?? '' ?>" required placeholder="Ruang Kelas">
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Deskripsi kategori..."><?= $edit_data['deskripsi'] ?? '' ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="kelola_kategori.php" class="btn btn-primary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;"><i class="fas fa-list"></i> Daftar Kategori</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $kategori->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['nama_kategori'] ?></strong></td>
                        <td><?= $row['deskripsi'] ?></td>
                        <td>
                            <a href="kelola_kategori.php?edit=<?= $row['kategori_id'] ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                            <a href="kelola_kategori.php?hapus=<?= $row['kategori_id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>