<?php
require_once 'config.php';
requireLogin();
checkRole(['admin', 'petugas']);

$db = new Database();
$conn = $db->getConnection();

$success = '';
$error = '';

// Handle Tambah/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sarpras_id = isset($_POST['sarpras_id']) ? (int)$_POST['sarpras_id'] : 0;
    $kode = sanitize($_POST['kode_sarpras']);
    $nama = sanitize($_POST['nama_sarpras']);
    $kategori_id = (int)$_POST['kategori_id'];
    $lokasi_id = (int)$_POST['lokasi_id'];
    $kondisi = sanitize($_POST['kondisi']);
    $jumlah = (int)$_POST['jumlah'];
    $tanggal_pengadaan = sanitize($_POST['tanggal_pengadaan']);
    $keterangan = sanitize($_POST['keterangan']);
    
    if ($sarpras_id > 0) {
        // Update
        $sql = "UPDATE sarana_prasarana SET kode_sarpras=?, nama_sarpras=?, kategori_id=?, lokasi_id=?, kondisi=?, jumlah=?, tanggal_pengadaan=?, keterangan=? WHERE sarpras_id=?";
        $stmt = $db->query($sql, [$kode, $nama, $kategori_id, $lokasi_id, $kondisi, $jumlah, $tanggal_pengadaan, $keterangan, $sarpras_id]);
        $success = "Data berhasil diupdate!";
    } else {
        // Insert
        $sql = "INSERT INTO sarana_prasarana (kode_sarpras, nama_sarpras, kategori_id, lokasi_id, kondisi, jumlah, tanggal_pengadaan, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->query($sql, [$kode, $nama, $kategori_id, $lokasi_id, $kondisi, $jumlah, $tanggal_pengadaan, $keterangan]);
        $success = "Data berhasil ditambahkan!";
    }
}

// Handle Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM sarana_prasarana WHERE sarpras_id = $id");
    $success = "Data berhasil dihapus!";
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM sarana_prasarana WHERE sarpras_id = $id");
    $edit_data = $result->fetch_assoc();
}

// Ambil semua data
$sarpras = $conn->query("
    SELECT s.*, l.nama_lokasi, k.nama_kategori 
    FROM sarana_prasarana s 
    JOIN lokasi l ON s.lokasi_id = l.lokasi_id
    JOIN kategori_sarpras k ON s.kategori_id = k.kategori_id
    ORDER BY s.sarpras_id DESC
");

$kategori = $conn->query("SELECT * FROM kategori_sarpras ORDER BY nama_kategori");
$lokasi = $conn->query("SELECT * FROM lokasi ORDER BY nama_lokasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sarpras - Sipsoe</title>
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
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-primary { background: #667eea; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-danger { background: #dc3545; color: white; }
        .btn:hover { opacity: 0.9; }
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
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-baik { background: #d4edda; color: #155724; }
        .badge-rusak-ringan { background: #fff3cd; color: #856404; }
        .badge-rusak-berat { background: #f8d7da; color: #721c24; }
        .badge-tidak-berfungsi { background: #dc3545; color: white; }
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
        <a href="kelola_sarpras.php" class="active"><i class="fas fa-cog"></i> Kelola Sarpras</a>
        <a href="kelola_kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="kelola_lokasi.php"><i class="fas fa-map-marker-alt"></i> Kelola Lokasi</a>
        <a href="kelola_user.php"><i class="fas fa-users"></i> Kelola User</a>
    </div>
    
    <div class="main-content">
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;">
                <i class="fas fa-<?= $edit_data ? 'edit' : 'plus' ?>"></i> 
                <?= $edit_data ? 'Edit' : 'Tambah' ?> Sarana & Prasarana
            </h2>
            
            <form method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="sarpras_id" value="<?= $edit_data['sarpras_id'] ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kode Sarpras *</label>
                        <input type="text" name="kode_sarpras" value="<?= $edit_data['kode_sarpras'] ?? '' ?>" required placeholder="SP-001">
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Sarpras *</label>
                        <input type="text" name="nama_sarpras" value="<?= $edit_data['nama_sarpras'] ?? '' ?>" required placeholder="Meja Kelas">
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori *</label>
                        <select name="kategori_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php 
                            $kategori->data_seek(0);
                            while ($k = $kategori->fetch_assoc()): 
                            ?>
                                <option value="<?= $k['kategori_id'] ?>" <?= ($edit_data && $edit_data['kategori_id'] == $k['kategori_id']) ? 'selected' : '' ?>>
                                    <?= $k['nama_kategori'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Lokasi *</label>
                        <select name="lokasi_id" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php 
                            $lokasi->data_seek(0);
                            while ($l = $lokasi->fetch_assoc()): 
                            ?>
                                <option value="<?= $l['lokasi_id'] ?>" <?= ($edit_data && $edit_data['lokasi_id'] == $l['lokasi_id']) ? 'selected' : '' ?>>
                                    <?= $l['nama_lokasi'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Kondisi *</label>
                        <select name="kondisi" required>
                            <option value="baik" <?= ($edit_data && $edit_data['kondisi'] == 'baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="rusak_ringan" <?= ($edit_data && $edit_data['kondisi'] == 'rusak_ringan') ? 'selected' : '' ?>>Rusak Ringan</option>
                            <option value="rusak_berat" <?= ($edit_data && $edit_data['kondisi'] == 'rusak_berat') ? 'selected' : '' ?>>Rusak Berat</option>
                            <option value="tidak_berfungsi" <?= ($edit_data && $edit_data['kondisi'] == 'tidak_berfungsi') ? 'selected' : '' ?>>Tidak Berfungsi</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" name="jumlah" value="<?= $edit_data['jumlah'] ?? '1' ?>" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal Pengadaan</label>
                        <input type="date" name="tanggal_pengadaan" value="<?= $edit_data['tanggal_pengadaan'] ?? '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Informasi tambahan..."><?= $edit_data['keterangan'] ?? '' ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="kelola_sarpras.php" class="btn btn-primary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;"><i class="fas fa-list"></i> Daftar Sarana & Prasarana</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $sarpras->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['kode_sarpras'] ?></strong></td>
                        <td><?= $row['nama_sarpras'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td><?= $row['nama_lokasi'] ?></td>
                        <td><span class="badge badge-<?= str_replace('_', '-', $row['kondisi']) ?>"><?= ucwords(str_replace('_', ' ', $row['kondisi'])) ?></span></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td>
                            <a href="kelola_sarpras.php?edit=<?= $row['sarpras_id'] ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="kelola_sarpras.php?hapus=<?= $row['sarpras_id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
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