<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPSOE - Sistem Informasi Prasarana & Sarana Satoe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0883efa8 0%, #7806eac4 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: white;
        }
        .nav-btn {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 50px 20px;
        }
        .hero-content {
            max-width: 800px;
        }
        .hero h1 {
            font-size: 56px;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease;
        }
        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
            animation: fadeInUp 1s ease;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
            animation: fadeInUp 1.2s ease;
        }
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.2);
        }
        .feature-card i {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
        }
        .btn {
            padding: 15px 40px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-primary {
            background: white;
            color: #667eea;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background: white;
            color: #667eea;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .footer {
            background: rgba(0,0,0,0.2);
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-school"></i>  >< SIPSOE ><
        </div>
        <a href="login.php" class="nav-btn">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
    </div>
    
    <div class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di SIPSOE</h1>
            <p>Sistem Informasi Prasarana dan Sarana Satoe - Solusi modern untuk mengelola fasilitas sekolah dengan efisien dan efektif</p>
            
            <div class="cta-buttons">
                <a href="login.php" class="btn btn-primary">
                    <i class="fas fa-rocket"></i> Mulai Sekarang
                </a>
                <a href="#features" class="btn btn-secondary">
                    <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                </a>
            </div>
            
            <div class="features" id="features">
                <div class="feature-card">
                    <i class="fas fa-database"></i>
                    <h3>Data sarpras Lengkap</h3>
                    <p>Kelola data sarana prasarana dengan sistem database yang terorganisir</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Laporan Kerusakan</h3>
                    <p>Warga sekolah dapat melaporkan kerusakan dengan mudah dan cepat</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Monitoring Real-time</h3>
                    <p>Dashboard interaktif untuk memantau kondisi fasilitas sekolah</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-tools"></i>
                    <h3>Manajemen Perawatan</h3>
                    <p>Tracking riwayat perbaikan dan pemeliharaan yang sistematis</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2025 SIPSOE - Sistem Informasi Prasarana & Sarana Satoe. All Rights Reserved.</p>
    </div>
</body>
</html>