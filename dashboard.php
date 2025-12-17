<?php
require_once 'config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Statistik Dashboard
$total_sarpras = $conn->query("SELECT COUNT(*) as total FROM sarana_prasarana")->fetch_assoc()['total'];
$sarpras_rusak = $conn->query("SELECT COUNT(*) as total FROM sarana_prasarana WHERE kondisi != 'baik'")->fetch_assoc()['total'];
$laporan_pending = $conn->query("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE status = 'pending'")->fetch_assoc()['total'];
$laporan_bulan_ini = $conn->query("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE MONTH(tanggal_laporan) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'];

// Laporan Terbaru
$laporan_terbaru = $conn->query("
    SELECT l.*, s.nama_sarpras, u.nama_lengkap, lok.nama_lokasi 
    FROM laporan_kerusakan l
    JOIN sarana_prasarana s ON l.sarpras_id = s.sarpras_id
    JOIN users u ON l.user_id = u.user_id
    JOIN lokasi lok ON s.lokasi_id = lok.lokasi_id
    ORDER BY l.tanggal_laporan DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sipsoe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .navbar {
            background: linear-gradient(135deg, #00a4ebff 0%, #181ec9ff 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h1 { font-size: 24px; }
        .user-info { 
            display: flex;
            align-items: center;
            gap: 15px;
        }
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
            background: #1c43f0ff;
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .stat-card i {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .stat-card h3 {
            font-size: 32px;
            margin: 10px 0;
        }
        .stat-card p {
            color: #666;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card h2 {
            margin-bottom: 20px;
            color: #333;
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
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-diproses { background: #cce5ff; color: #004085; }
        .badge-selesai { background: #d4edda; color: #155724; }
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
        .btn-primary { background: #2d4fe7d8; color: white; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-school"></i> SIPSOE</h1>
        <div class="user-info">
            <span><i class="fas fa-user-circle"></i> <?= $_SESSION['nama'] ?> (<?= ucfirst($_SESSION['role']) ?>)</span>
            <a href="logout.php" style="color: white;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="sidebar">
        <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="sarpras.php"><i class="fas fa-building"></i> Data Sarpras</a>
        <a href="laporan.php"><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</a>
        <?php if ($_SESSION['role'] == 'siswa'): ?>
            <a href="buat_laporan.php"><i class="fas fa-plus-circle"></i> Buat Laporan</a>
        <?php endif; ?>
    </div>
    
    <div class="main-content">
        <h2 style="margin-bottom: 20px;">Dashboard Overview</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-box" style="color: #1325c7ff;"></i>
                <h3><?= $total_sarpras ?></h3>
                <p>Total Sarana & Prasarana</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-exclamation-circle" style="color: #ff0000ff;"></i>
                <h3><?= $sarpras_rusak ?></h3>
                <p>Sarpras Rusak/Perlu Perbaikan</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-clock" style="color: #d000ffff;"></i>
                <h3><?= $laporan_pending ?></h3>
                <p>Laporan Menunggu</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-chart-line" style="color: #2ecc71;"></i>
                <h3><?= $laporan_bulan_ini ?></h3>
                <p>Laporan Bulan Ini</p>
            </div>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-list"></i> Laporan Kerusakan Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Sarana/Prasarana</th>
                        <th>Lokasi</th>
                        <th>Pelapor</th>
                        <th>Tingkat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $laporan_terbaru->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nama_sarpras'] ?></td>
                        <td><?= $row['nama_lokasi'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><span class="badge badge-<?= $row['tingkat_kerusakan'] ?>"><?= ucfirst($row['tingkat_kerusakan']) ?></span></td>
                        <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_laporan'])) ?></td>
                        <td>
                            <a href="detail_laporan.php?id=<?= $row['laporan_id'] ?>" class="btn btn-primary">LIHAT</a>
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