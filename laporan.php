<?php
require_once 'config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Filter berdasarkan role
if ($_SESSION['role'] == 'siswa') {
    $laporan = $conn->query("
        SELECT l.*, s.nama_sarpras, s.kode_sarpras, u.nama_lengkap, lok.nama_lokasi
        FROM laporan_kerusakan l
        JOIN sarana_prasarana s ON l.sarpras_id = s.sarpras_id
        JOIN users u ON l.user_id = u.user_id
        JOIN lokasi lok ON s.lokasi_id = lok.lokasi_id
        WHERE l.user_id = {$_SESSION['user_id']}
        ORDER BY l.tanggal_laporan DESC
    ");
} else {
    $laporan = $conn->query("
        SELECT l.*, s.nama_sarpras, s.kode_sarpras, u.nama_lengkap, lok.nama_lokasi
        FROM laporan_kerusakan l
        JOIN sarana_prasarana s ON l.sarpras_id = s.sarpras_id
        JOIN users u ON l.user_id = u.user_id
        JOIN lokasi lok ON s.lokasi_id = lok.lokasi_id
        ORDER BY l.tanggal_laporan DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kerusakan - Sipsoe</title>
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
        }
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .tab {
            padding: 10px 20px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .tab:hover, .tab.active {
            background: #667eea;
            color: white;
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
        table tr:hover {
            background: #f8f9fa;
        }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-diproses { background: #cce5ff; color: #004085; }
        .badge-selesai { background: #d4edda; color: #155724; }
        .badge-ditolak { background: #f8d7da; color: #721c24; }
        .badge-ringan { background: #d1ecf1; color: #0c5460; }
        .badge-sedang { background: #fff3cd; color: #856404; }
        .badge-berat { background: #f8d7da; color: #721c24; }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-primary { background: #667eea; color: white; }
        .btn-success { background: #28a745; color: white; }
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
        <div class="card">
            <h2 style="margin-bottom: 20px;"><i class="fas fa-list"></i> Laporan Kerusakan</h2>
            
            <?php if ($_SESSION['role'] == 'siswa'): ?>
                <div style="margin-bottom: 20px;">
                    <a href="buat_laporan.php" class="btn btn-success">
                        <i class="fas fa-plus"></i> Buat Laporan Baru
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="filter-tabs">
                <button class="tab active" data-status="all">Semua</button>
                <button class="tab" data-status="pending">Pending</button>
                <button class="tab" data-status="diproses">Diproses</button>
                <button class="tab" data-status="selesai">Selesai</button>
            </div>
            
            <table id="laporanTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Sarpras</th>
                        <th>Lokasi</th>
                        <?php if ($_SESSION['role'] != 'siswa'): ?>
                        <th>Pelapor</th>
                        <?php endif; ?>
                        <th>Tingkat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $laporan->fetch_assoc()): ?>
                    <tr data-status="<?= $row['status'] ?>">
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_laporan'])) ?></td>
                        <td><strong><?= $row['judul_laporan'] ?></strong></td>
                        <td><?= $row['nama_sarpras'] ?></td>
                        <td><?= $row['nama_lokasi'] ?></td>
                        <?php if ($_SESSION['role'] != 'siswa'): ?>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <?php endif; ?>
                        <td><span class="badge badge-<?= $row['tingkat_kerusakan'] ?>"><?= ucfirst($row['tingkat_kerusakan']) ?></span></td>
                        <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        const tabs = document.querySelectorAll('.tab');
        const rows = document.querySelectorAll('#laporanTable tbody tr');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const status = this.dataset.status;
                
                rows.forEach(row => {
                    if (status === 'all' || row.dataset.status === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php $db->close(); ?>