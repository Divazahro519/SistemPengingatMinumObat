<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

// Debug: Tampilkan error
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Tangani konfirmasi konsumsi obat
if (isset($_GET['konsumsi'])) {
    $jadwal_id = mysqli_real_escape_string($conn, $_GET['konsumsi']);
    $waktu_konsumsi = date('Y-m-d H:i:s');
    
    // Cek apakah kolom status ada di jadwal_minum
    $check_status_col = mysqli_query($conn, "SHOW COLUMNS FROM jadwal_minum LIKE 'status'");
    $has_status = mysqli_num_rows($check_status_col) > 0;
    
    // Bangun query update dinamis
    $query_update = "UPDATE jadwal_minum SET 
                     waktu_konsumsi = '$waktu_konsumsi',
                     updated_at = NOW()";
    
    if ($has_status) {
        $query_update .= ", status = 'selesai'";
    }
    
    $query_update .= " WHERE id_jadwal = '$jadwal_id'";
    
    if (mysqli_query($conn, $query_update)) {
        // Catat ke tabel konsumsi_obat - gunakan id_jadwal sebagai foreign key
        $query_insert = "INSERT INTO konsumsi_obat (id_jadwal, waktu_konsumsi, status) 
                         VALUES ('$jadwal_id', '$waktu_konsumsi', 'selesai')";
        mysqli_query($conn, $query_insert);
        
        header("Location: index.php?success=Obat berhasil ditandai sebagai dikonsumsi");
        exit();
    } else {
        $error = "Gagal menandai obat sebagai dikonsumsi: " . mysqli_error($conn);
    }
}

// Cek struktur tabel jadwal_minum terlebih dahulu
$query_check = "SHOW COLUMNS FROM jadwal_minum";
$result_check = mysqli_query($conn, $query_check);
$columns = [];
while ($row = mysqli_fetch_assoc($result_check)) {
    $columns[] = $row['Field'];
}

// Cek struktur tabel konsumsi_obat
$query_check_konsumsi = "SHOW COLUMNS FROM konsumsi_obat";
$result_check_konsumsi = mysqli_query($conn, $query_check_konsumsi);
$columns_konsumsi = [];
while ($row = mysqli_fetch_assoc($result_check_konsumsi)) {
    $columns_konsumsi[] = $row['Field'];
}

// Tentukan nama kolom foreign key yang benar
$fk_column = 'id_jadwal'; // default
if (in_array('id_jadwai', $columns_konsumsi)) {
    $fk_column = 'id_jadwai';
} elseif (in_array('id_jadwal', $columns_konsumsi)) {
    $fk_column = 'id_jadwal';
}

// Bangun query dinamis berdasarkan kolom yang ada
$hari_ini = date('Y-m-d');
$select_fields = "j.id_jadwal, j.waktu_minum, p.nama as nama_pasien, p.no_telepon, o.nama_obat";

// Tambahkan kolom jika ada di tabel
if (in_array('catatan', $columns)) {
    $select_fields .= ", j.catatan";
}
if (in_array('dosis', $columns)) {
    $select_fields .= ", j.dosis";
}

// Bangun kondisi WHERE dinamis
$where_conditions = "WHERE DATE(j.waktu_minum) = '$hari_ini'";

// Cek apakah kolom status ada, jika tidak gunakan waktu_konsumsi
if (in_array('status', $columns)) {
    $where_conditions .= " AND (j.status IS NULL OR j.status = 'menunggu')";
} elseif (in_array('waktu_konsumsi', $columns)) {
    $where_conditions .= " AND j.waktu_konsumsi IS NULL";
} else {
    // Jika tidak ada kolom status atau waktu_konsumsi, ambil semua jadwal hari ini
    $where_conditions .= " AND 1=1";
}

// Ambil jadwal hari ini yang belum dikonsumsi
$query_today = "SELECT 
                    $select_fields
                FROM jadwal_minum j
                JOIN pasien p ON j.id_pasien = p.id_pasien
                JOIN obat o ON j.id_obat = o.id_obat
                $where_conditions
                ORDER BY j.waktu_minum ASC";
$result_today = mysqli_query($conn, $query_today);
$today_schedules = [];
while ($row = mysqli_fetch_assoc($result_today)) {
    $today_schedules[] = $row;
}

// Ambil riwayat konsumsi dari tabel konsumsi_obat (7 hari terakhir) - PERBAIKAN DI SINI
$tujuh_hari_lalu = date('Y-m-d', strtotime('-7 days'));
$query_history = "SELECT 
                    k.id_konsumsi,
                    k.waktu_konsumsi,
                    k.status as konsumsi_status,
                    k.created_at,
                    k.$fk_column as id_jadwal
                FROM konsumsi_obat k
                WHERE DATE(k.waktu_konsumsi) >= '$tujuh_hari_lalu'
                ORDER BY k.waktu_konsumsi DESC
                LIMIT 50";
$result_history = mysqli_query($conn, $query_history);
$consumptions = [];
while ($row = mysqli_fetch_assoc($result_history)) {
    // Coba ambil data tambahan dari jadwal jika ada
    $jadwal_id = $row['id_jadwal'];
    $query_jadwal = "SELECT 
                        j.waktu_minum,
                        p.nama as nama_pasien,
                        o.nama_obat
                    FROM jadwal_minum j
                    LEFT JOIN pasien p ON j.id_pasien = p.id_pasien
                    LEFT JOIN obat o ON j.id_obat = o.id_obat
                    WHERE j.id_jadwal = '$jadwal_id'";
    $result_jadwal = mysqli_query($conn, $query_jadwal);
    $jadwal_data = mysqli_fetch_assoc($result_jadwal);
    
    if ($jadwal_data) {
        $row = array_merge($row, $jadwal_data);
    }
    
    $consumptions[] = $row;
}

// Hitung statistik - Bangun query dinamis berdasarkan kolom yang ada
$query_stats = "SELECT 
                COUNT(*) as total_jadwal_hari_ini,
                SUM(CASE WHEN waktu_konsumsi IS NOT NULL THEN 1 ELSE 0 END) as sudah_dikonsumsi,
                SUM(CASE WHEN waktu_konsumsi IS NULL THEN 1 ELSE 0 END) as belum_dikonsumsi
                FROM jadwal_minum 
                WHERE DATE(waktu_minum) = '$hari_ini'";
$result_stats = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($result_stats);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Konsumsi Obat - Sistem Pengingat Minum Obat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #1abc9c;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        /* Header Styles */
        .main-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            padding: 20px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .header-left h1 {
            font-size: 1.6rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header-left h1 i {
            color: #3498db;
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            color: #bdc3c7;
        }
        
        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .breadcrumb a:hover {
            color: #2980b9;
        }
        
        .breadcrumb .separator {
            color: #7f8c8d;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .btn-back {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .user-role {
            font-size: 0.8rem;
            color: #bdc3c7;
        }
        
        /* Main Container */
        .main-container {
            margin: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Content Header */
        .content-header {
            background: #f8f9fa;
            padding: 25px 40px;
            border-bottom: 1px solid var(--border);
        }
        
        .content-header h1 {
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .content-header p {
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        /* Stats Row */
        .stats-row {
            display: flex;
            background: #f8f9fa;
            padding: 15px 40px;
            border-bottom: 1px solid var(--border);
        }
        
        .stat-item {
            flex: 1;
            padding: 15px;
            text-align: center;
            border-right: 1px solid var(--border);
        }
        
        .stat-item:last-child {
            border-right: none;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        /* Content Container */
        .content-container {
            padding: 30px 40px;
        }
        
        /* Alert Styles */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid transparent;
        }
        
        .alert-success {
            background-color: #d1f7c4;
            border-color: var(--success);
            color: var(--success);
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: var(--danger);
            color: #721c24;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border-color: var(--info);
            color: #0c5460;
        }
        
        /* Card Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, #1a252f 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .card-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Table Styles */
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .table th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }
        
        .table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            color: var(--dark);
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .badge-success {
            background-color: #d1f7c4;
            color: var(--success);
        }
        
        .badge-warning {
            background-color: #ffeaa7;
            color: var(--warning);
        }
        
        .badge-danger {
            background-color: #ffcccc;
            color: var(--danger);
        }
        
        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        /* Button Styles */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #219653 100%);
            color: white;
            border: none;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
            border: none;
        }
        
        /* Time Display */
        .time-display {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.1rem;
        }
        
        .time-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 3px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-state-icon {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 15px;
        }
        
        .empty-state-text {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        /* Footer */
        .main-footer {
            background: #2c3e50;
            color: white;
            padding: 25px 30px;
            margin-top: 50px;
            text-align: center;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .footer-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .footer-left {
            text-align: left;
        }
        
        .footer-right {
            text-align: right;
        }
        
        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #ecf0f1;
        }
        
        .footer-subtitle {
            font-size: 0.9rem;
            color: #bdc3c7;
        }
        
        .copyright {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #95a5a6;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .stats-row {
                flex-wrap: wrap;
            }
            
            .stat-item {
                flex: 0 0 50%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }
            
            .stat-item:nth-child(even) {
                border-left: 1px solid var(--border);
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .header-left, .header-right {
                width: 100%;
                justify-content: center;
            }
            
            .footer-info {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .footer-left, .footer-right {
                text-align: center;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 15px;
            }
            
            .content-header {
                padding: 20px;
            }
            
            .content-container {
                padding: 20px;
            }
            
            .content-header h1 {
                font-size: 1.6rem;
            }
            
            .table-responsive {
                margin: 0 -20px;
                border-radius: 0;
            }
            
            .table th,
            .table td {
                padding: 12px 15px;
            }
            
            .stats-row {
                padding: 15px 20px;
            }
        }
        
        @media (max-width: 480px) {
            .main-container {
                margin: 10px;
            }
            
            .content-header h1 {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .card-header h3 {
                font-size: 1.1rem;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
                margin-bottom: 5px;
            }
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        .mt-3 {
            margin-top: 1rem !important;
        }
        
        .text-center {
            text-align: center !important;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1><i class="fas fa-pills"></i> Catatan Konsumsi Obat</h1>
                <div class="breadcrumb">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Jadwal Minum</a>
                    <span class="separator">/</span>
                    <span>Catatan Konsumsi</span>
                </div>
            </div>
            
            <div class="header-right">
                <a href="index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Jadwal
                </a>
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div class="user-details">
                        <div class="user-name">Administrator</div>
                        <div class="user-role">Admin Sistem</div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Container -->
    <div class="main-container">
        <!-- Content Header -->
        <div class="content-header">
            <h1><i class="fas fa-pills"></i> Catatan Konsumsi Obat</h1>
            <p>Pantau dan catat konsumsi obat pasien secara real-time</p>
        </div>
        
        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-calendar-day"></i> Jadwal Hari Ini</div>
                <div class="stat-value"><?php echo isset($stats['total_jadwal_hari_ini']) ? $stats['total_jadwal_hari_ini'] : (isset($today_schedules) ? count($today_schedules) : 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-check-circle"></i> Sudah Dikonsumsi</div>
                <div class="stat-value"><?php echo isset($stats['sudah_dikonsumsi']) ? $stats['sudah_dikonsumsi'] : 0; ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-clock"></i> Belum Dikonsumsi</div>
                <div class="stat-value"><?php echo isset($stats['belum_dikonsumsi']) ? $stats['belum_dikonsumsi'] : (isset($today_schedules) ? count($today_schedules) : 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-history"></i> Total Riwayat</div>
                <div class="stat-value"><?php echo isset($consumptions) ? count($consumptions) : 0; ?></div>
            </div>
        </div>
        
        <!-- Content Container -->
        <div class="content-container">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Today's Schedules Card -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-day"></i> Jadwal Hari Ini yang Belum Dikonsumsi</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($today_schedules) && count($today_schedules) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>WAKTU</th>
                                        <th>PASIEN</th>
                                        <th>OBAT</th>
                                        <?php if (in_array('catatan', $columns)): ?>
                                            <th>CATATAN</th>
                                        <?php endif; ?>
                                        <?php if (in_array('dosis', $columns)): ?>
                                            <th>DOSIS</th>
                                        <?php endif; ?>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($today_schedules as $schedule): ?>
                                        <tr>
                                            <td>
                                                <div class="time-display"><?php echo date('H:i', strtotime($schedule['waktu_minum'])); ?></div>
                                                <div class="time-label"><?php echo date('d M Y', strtotime($schedule['waktu_minum'])); ?></div>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($schedule['nama_pasien']); ?></strong><br>
                                                <small><?php echo htmlspecialchars($schedule['no_telepon']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($schedule['nama_obat']); ?></td>
                                            <?php if (in_array('catatan', $columns) && isset($schedule['catatan'])): ?>
                                                <td>
                                                    <?php if (!empty($schedule['catatan'])): ?>
                                                        <small><?php echo htmlspecialchars($schedule['catatan']); ?></small>
                                                    <?php else: ?>
                                                        <small class="text-muted">Tidak ada catatan</small>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                            <?php if (in_array('dosis', $columns) && isset($schedule['dosis'])): ?>
                                                <td>
                                                    <span class="status-badge badge-info">
                                                        <i class="fas fa-capsules"></i> <?php echo htmlspecialchars($schedule['dosis']); ?>
                                                    </span>
                                                </td>
                                            <?php endif; ?>
                                            <td>
                                                <a href="?konsumsi=<?php echo $schedule['id_jadwal']; ?>" 
                                                   class="btn btn-success btn-sm"
                                                   onclick="return confirm('Konfirmasi bahwa obat telah dikonsumsi oleh pasien?')">
                                                    <i class="fas fa-check"></i> Tandai Sudah Diminum
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="empty-state-text">
                                Semua jadwal minum obat untuk hari ini telah dikonsumsi.
                            </div>
                            <div class="empty-state-info">
                                <small class="text-muted">Status terakhir diperbarui: <?php echo date('d M Y H:i'); ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Consumption History Card -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Riwayat Konsumsi (7 Hari Terakhir)</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($consumptions) && count($consumptions) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>TANGGAL</th>
                                        <th>PASIEN</th>
                                        <th>OBAT</th>
                                        <th>KONSUMSI</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($consumptions as $consumption): ?>
                                        <?php 
                                        $konsumsi_waktu = strtotime($consumption['waktu_konsumsi']);
                                        $jadwal_waktu = !empty($consumption['waktu_minum']) ? strtotime($consumption['waktu_minum']) : $konsumsi_waktu;
                                        
                                        $selisih = $konsumsi_waktu - $jadwal_waktu;
                                        $selisih_menit = round($selisih / 60);
                                        
                                        // Tentukan status berdasarkan tabel konsumsi_obat
                                        $konsumsi_status = strtolower($consumption['konsumsi_status'] ?? '');
                                        
                                        if ($konsumsi_status == 'terlambat' || $konsumsi_status == 'lewat') {
                                            $status_class = 'badge-warning';
                                            $status_text = 'Terlambat';
                                            $status_icon = 'fa-clock';
                                        } elseif ($konsumsi_status == 'sudah' || $konsumsi_status == 'selesai') {
                                            if ($selisih_menit <= 30) {
                                                $status_class = 'badge-success';
                                                $status_text = 'Tepat Waktu';
                                                $status_icon = 'fa-check-circle';
                                            } else {
                                                $status_class = 'badge-warning';
                                                $status_text = 'Terlambat ' . abs($selisih_menit) . ' menit';
                                                $status_icon = 'fa-clock';
                                            }
                                        } else {
                                            $status_class = 'badge-info';
                                            $status_text = 'Dikonsumsi';
                                            $status_icon = 'fa-check';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="time-display"><?php echo date('d/m/Y', $konsumsi_waktu); ?></div>
                                                <div class="time-label"><?php echo date('l', $konsumsi_waktu); ?></div>
                                            </td>
                                            <td><?php echo !empty($consumption['nama_pasien']) ? htmlspecialchars($consumption['nama_pasien']) : 'Pasien tidak ditemukan'; ?></td>
                                            <td>
                                                <?php if (!empty($consumption['nama_obat'])): ?>
                                                    <strong><?php echo htmlspecialchars($consumption['nama_obat']); ?></strong>
                                                <?php else: ?>
                                                    <span class="text-muted">Data tidak tersedia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="time-display"><?php echo date('H:i', $konsumsi_waktu); ?></div>
                                                <div class="time-label">Waktu Konsumsi</div>
                                            </td>
                                            <td>
                                                <span class="status-badge <?php echo $status_class; ?>">
                                                    <i class="fas <?php echo $status_icon; ?>"></i> <?php echo $status_text; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                Menampilkan <?php echo min(50, count($consumptions)); ?> dari total riwayat konsumsi 7 hari terakhir
                            </small>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="empty-state-text">
                                Belum ada riwayat konsumsi obat dalam 7 hari terakhir.
                            </div>
                            <div class="empty-state-info">
                                <small class="text-muted">Riwayat akan muncul setelah Anda menandai obat sebagai dikonsumsi</small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-info">
                <div class="footer-left">
                    <div class="footer-title">Universitas Pelita Bangsa</div>
                    <div class="footer-subtitle">Program Studi Teknik Informatika - Fakultas Teknik</div>
                </div>
                <div class="footer-right">
                    <div class="footer-title">Sistem Pengingat Minum Obat</div>
                    <div class="footer-subtitle">Manajemen Konsumsi Obat - Dashboard Administrator</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Auto-refresh setiap 60 detik untuk update real-time
        setInterval(function() {
            // Cek jika ada jadwal yang belum dikonsumsi
            const hasPendingSchedules = <?php echo isset($today_schedules) && count($today_schedules) > 0 ? 'true' : 'false'; ?>;
            if (hasPendingSchedules) {
                // Refresh halaman jika ada jadwal yang belum dikonsumsi
                location.reload();
            }
        }, 60000); // 60 detik
        
        // Confirmation for marking as consumed
        document.querySelectorAll('.btn-success').forEach(button => {
            button.addEventListener('click', function(e) {
                const patientName = this.closest('tr').querySelector('td:nth-child(2) strong').textContent;
                const medicineName = this.closest('tr').querySelector('td:nth-child(3)').textContent;
                const time = this.closest('tr').querySelector('.time-display').textContent;
                
                if (!confirm(`Konfirmasi konsumsi obat:\n\nPasien: ${patientName}\nObat: ${medicineName}\nWaktu: ${time}\n\nApakah Anda yakin?`)) {
                    e.preventDefault();
                }
            });
        });
        
        // Format time display
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const timeElements = document.querySelectorAll('.time-display');
            
            timeElements.forEach(element => {
                const timeText = element.textContent.trim();
                if (timeText.match(/^\d{1,2}:\d{2}$/)) {
                    const [hours, minutes] = timeText.split(':');
                    const scheduleTime = new Date();
                    scheduleTime.setHours(hours, minutes, 0, 0);
                    
                    // Highlight jika waktu sudah lewat
                    if (scheduleTime < now && !element.closest('tr').querySelector('.btn-success')) {
                        element.style.color = 'var(--danger)';
                        element.innerHTML = timeText + ' <i class="fas fa-exclamation-circle" style="font-size: 0.8em;"></i>';
                    }
                }
            });
        });
    </script>
</body>
</html>