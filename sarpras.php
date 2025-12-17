<?php
require_once 'config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Ambil data sarpras dengan join
$sarpras = $conn->query("
    SELECT s.*, l.nama_lokasi, l.gedung, l.lantai, k.nama_kategori 
    FROM sarana_prasarana s 
    JOIN lokasi l ON s.lokasi_id = l.lokasi_id
    JOIN kategori_sarpras k ON s.kategori_id = k.kategori_id
    ORDER BY s.nama_sarpras
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sarpras - Sipsoe</title>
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
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-section input, .filter-section select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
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
            display: inline-block;
        }
        .badge-baik { background: #d4edda; color: #155724; }
        .badge-rusak-ringan { background: #fff3cd; color: #856404; }
        .badge-rusak-berat { background: #f8d7da; color: #721c24; }
        .badge-tidak-berfungsi { background: #dc3545; color: white; }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-primary { background: #667eea; color: white; }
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
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="sarpras.php" class="active"><i class="fas fa-building"></i> Data Sarpras</a>
        <a href="laporan.php"><i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan</a>
        <?php if ($_SESSION['role'] == 'siswa'): ?>
            <a href="buat_laporan.php"><i class="fas fa-plus-circle"></i> Buat Laporan</a>
        <?php endif; ?>
    </div>
    
    <div class="main-content">
        <div class="card">
            <h2><i class="fas fa-building"></i> Data Sarana & Prasarana</h2>
            
            <div class="filter-section">
                <input type="text" id="searchInput" placeholder="🔍 Cari nama sarpras..." style="flex: 1;">
                <select id="filterKondisi">
                    <option value="">Semua Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                    <option value="tidak_berfungsi">Tidak Berfungsi</option>
                </select>
            </div>
            
            <table id="sarprasTable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Sarpras</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $sarpras->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['kode_sarpras'] ?></strong></td>
                        <td><?= $row['nama_sarpras'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td>
                            <?= $row['nama_lokasi'] ?><br>
                            <small style="color: #666;"><?= $row['gedung'] ?>, <?= $row['lantai'] ?></small>
                        </td>
                        <td>
                            <span class="badge badge-<?= str_replace('_', '-', $row['kondisi']) ?>">
                                <?= ucwords(str_replace('_', ' ', $row['kondisi'])) ?>
                            </span>
                        </td>
                        <td><?= $row['jumlah'] ?> unit</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        const searchInput = document.getElementById('searchInput');
        const filterKondisi = document.getElementById('filterKondisi');
        const rows = document.querySelectorAll('#sarprasTable tbody tr');
        
        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const kondisi = filterKondisi.value.toLowerCase();
            
            rows.forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();
                const rowKondisi = row.cells[4].querySelector('.badge').className.toLowerCase();
                
                const matchSearch = nama.includes(searchTerm);
                const matchKondisi = !kondisi || rowKondisi.includes(kondisi);
                
                row.style.display = matchSearch && matchKondisi ? '' : 'none';
            });
        }
        
        searchInput.addEventListener('keyup', filterTable);
        filterKondisi.addEventListener('change', filterTable);
    </script>
</body>
</html>
<?php $db->close(); ?>