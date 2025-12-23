<?php
// index.php - Dashboard utama
require_once 'config/session.php';
require_once 'config/database.php';

// Ambil statistik
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM admin) as total_admin,
        (SELECT COUNT(*) FROM pasien) as total_pasien,
        (SELECT COUNT(*) FROM obat) as total_obat,
        (SELECT COUNT(*) FROM jadwal_minum) as total_jadwal,
        (SELECT COUNT(*) FROM konsumsi_obat WHERE DATE(waktu_konsumsi) = CURDATE()) as konsumsi_hari_ini
";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// PERBAIKAN: Ambil semua jadwal aktif
$today_query = "
    SELECT j.*, p.nama as nama_pasien, o.nama_obat 
    FROM jadwal_minum j
    LEFT JOIN pasien p ON j.id_pasien = p.id_pasien
    LEFT JOIN obat o ON j.id_obat = o.id_obat
    ORDER BY j.waktu_minum ASC
    LIMIT 15
";
$today_result = mysqli_query($conn, $today_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengingat Minum Obat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.5rem;
            color: #fff;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .logo span {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info span {
            font-weight: 500;
        }
        
        .logout-btn {
            background-color: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 20px;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background-color: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .main-container {
            display: flex;
            min-height: calc(100vh - 140px);
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #2c3e50, #34495e);
            color: white;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1rem;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            border-left: 4px solid #3498db;
            color: white;
        }
        
        .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.15);
            border-left: 4px solid #3498db;
            color: white;
            font-weight: 500;
        }
        
        .sidebar-menu i {
            width: 25px;
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .content {
            flex-grow: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }
        
        .content-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .content-header h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .content-header p {
            color: #7f8c8d;
            font-size: 0.95rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 5px;
        }
        
        .card-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .card-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .card-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
        }
        
        .status-sudah {
            background: #d4edda;
            color: #155724;
        }
        
        .status-terlambat {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-lewat {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-menunggu {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-terlewat {
            background: #ffeaa7;
            color: #d63031;
        }
        
        .debug-info {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <?php include 'view/header.php'; ?>
    
    <div class="main-container">
        <?php include 'view/sidebar.php'; ?>
        
        <div class="content">
            <div class="content-header">
                <h2><i class="fas fa-home"></i> Dashboard Sistem</h2>
                <p>Selamat datang, <strong><?php echo $_SESSION['nama'] ?? 'Admin'; ?></strong>! Berikut ringkasan sistem pengingat minum obat.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card card-1">
                    <i class="fas fa-user-shield"></i>
                    <h3><?php echo $stats['total_admin'] ?? 0; ?></h3>
                    <p>Total Admin</p>
                </div>
                
                <div class="stat-card card-2">
                    <i class="fas fa-user-injured"></i>
                    <h3><?php echo $stats['total_pasien'] ?? 0; ?></h3>
                    <p>Total Pasien</p>
                </div>
                
                <div class="stat-card card-3">
                    <i class="fas fa-pills"></i>
                    <h3><?php echo $stats['total_obat'] ?? 0; ?></h3>
                    <p>Total Obat</p>
                </div>
                
                <div class="stat-card card-4">
                    <i class="fas fa-check-circle"></i>
                    <h3><?php echo $stats['konsumsi_hari_ini'] ?? 0; ?></h3>
                    <p>Konsumsi Hari Ini</p>
                </div>
            </div>
            
            <div class="table-container">
                <h3 style="color: #2c3e50; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-calendar-day"></i> Jadwal Minum Obat
                    <span style="font-size: 0.9rem; color: #666; margin-left: auto;">
                        <i class="fas fa-info-circle"></i> Menampilkan semua jadwal aktif
                    </span>
                </h3>
                
                <?php 
                // Debug: Cek apakah query berhasil
                if(!$today_result) {
                    echo '<div style="padding: 15px; background: #f8d7da; color: #721c24; border-radius: 8px; margin-bottom: 20px;">
                            <strong>Error Query:</strong> ' . mysqli_error($conn) . '
                          </div>';
                }
                
                if($today_result && mysqli_num_rows($today_result) > 0): 
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Obat</th>
                            <th>Waktu Minum</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($jadwal = mysqli_fetch_assoc($today_result)): 
                            // Debug: Cek struktur array jadwal
                            // echo '<pre>'; print_r($jadwal); echo '</pre>';
                            
                            // Tentukan ID jadwal yang benar
                            // Coba beberapa kemungkinan nama kolom
                            $id_jadwal = $jadwal['id_judwal'] ?? $jadwal['id_jadwal'] ?? $jadwal['id'] ?? 0;
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <?php 
                                echo $jadwal['nama_pasien'] ?? 'Pasien ID: ' . ($jadwal['id_pasien'] ?? 'N/A');
                                ?>
                            </td>
                            <td>
                                <?php 
                                echo $jadwal['nama_obat'] ?? 'Obat ID: ' . ($jadwal['id_obat'] ?? 'N/A');
                                ?>
                            </td>
                            <td>
                                <span class="status-badge status-menunggu">
                                    <i class="fas fa-clock"></i> <?php echo $jadwal['waktu_minum'] ?? '-'; ?>
                                </span>
                            </td>
                            <td><?php echo $jadwal['keterangan'] ?? '-'; ?></td>
                            <td>
                                <?php 
                                // PERBAIKAN: Cek dulu apakah id_jadwal valid
                                if($id_jadwal > 0) {
                                    // Query yang aman dari SQL injection
                                    $check_query = "SELECT * FROM konsumsi_obat WHERE id_jadwal = $id_jadwal AND DATE(waktu_konsumsi) = CURDATE()";
                                    $check_result = mysqli_query($conn, $check_query);
                                    
                                    if($check_result && mysqli_num_rows($check_result) > 0) {
                                        $konsumsi = mysqli_fetch_assoc($check_result);
                                        $status = $konsumsi['status'] ?? 'menunggu';
                                        
                                        if($status == 'sudah') {
                                            echo '<span class="status-badge status-sudah">
                                                    <i class="fas fa-check"></i> Sudah Minum
                                                  </span>';
                                        } elseif($status == 'terlambat') {
                                            echo '<span class="status-badge status-terlambat">
                                                    <i class="fas fa-exclamation-triangle"></i> Terlambat
                                                  </span>';
                                        } elseif($status == 'lewat') {
                                            echo '<span class="status-badge status-lewat">
                                                    <i class="fas fa-times-circle"></i> Lewat
                                                  </span>';
                                        } else {
                                            echo '<span class="status-badge status-menunggu">
                                                    <i class="fas fa-clock"></i> Menunggu
                                                  </span>';
                                        }
                                    } else {
                                        // Jika belum ada konsumsi
                                        $waktu_sekarang = date('H:i:s');
                                        $waktu_jadwal = $jadwal['waktu_minum'] ?? '00:00:00';
                                        
                                        if($waktu_sekarang > $waktu_jadwal) {
                                            echo '<span class="status-badge status-terlewat">
                                                    <i class="fas fa-hourglass-end"></i> Terlewat
                                                  </span>';
                                        } else {
                                            echo '<span class="status-badge status-menunggu">
                                                    <i class="fas fa-clock"></i> Menunggu
                                                  </span>';
                                        }
                                    }
                                } else {
                                    echo '<span class="status-badge" style="background: #f1f1f1; color: #666;">
                                            <i class="fas fa-question-circle"></i> ID Tidak Valid
                                          </span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.3;"></i>
                    <p>Tidak ada jadwal minum obat ditemukan.</p>
                    
                    <?php 
                    // Debug informasi
                    $check_jadwal = mysqli_query($conn, "SELECT COUNT(*) as total FROM jadwal_minum");
                    $total_jadwal = $check_jadwal ? mysqli_fetch_assoc($check_jadwal) : ['total' => 'Error'];
                    
                    // Cek struktur tabel jadwal_minum
                    $structure_query = mysqli_query($conn, "SHOW COLUMNS FROM jadwal_minum");
                    $columns = [];
                    if($structure_query) {
                        while($col = mysqli_fetch_assoc($structure_query)) {
                            $columns[] = $col['Field'];
                        }
                    }
                    ?>
                    
                    <div class="debug-info">
                        <p><strong>Informasi Debug:</strong></p>
                        <p>• Total jadwal di database: <?php echo $total_jadwal['total']; ?></p>
                        <p>• Kolom dalam tabel jadwal_minum: <?php echo implode(', ', $columns); ?></p>
                        <p>• <a href="jadwal/index.php" style="color: #667eea;">Lihat semua jadwal</a> | 
                           <a href="jadwal/create.php" style="color: #28a745;">Tambah jadwal baru</a></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'view/footer.php'; ?>
</body>
</html>