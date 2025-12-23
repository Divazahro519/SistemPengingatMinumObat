<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    if ($id > 0) {
        $query = "DELETE FROM obat WHERE id_obat = $id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Obat berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus obat: " . mysqli_error($conn);
        }
    }
    header("Location: index.php");
    exit();
}

// Get all medicines with join to admin
$query = "SELECT o.*, a.nama as admin_nama 
          FROM obat o 
          LEFT JOIN admin a ON o.id_admin = a.id_admin 
          ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $query);
$total_obat = mysqli_num_rows($result);

// Get statistics
$query_stats = "SELECT COUNT(*) as total FROM obat";
$result_stats = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($result_stats);
$total_obat = $stats['total'] ?? 0;

// Hitung obat yang dibuat hari ini
$today = date('Y-m-d');
$query_today = "SELECT COUNT(*) as today_count FROM obat WHERE DATE(created_at) = '$today'";
$result_today = mysqli_query($conn, $query_today);
$today_stats = mysqli_fetch_assoc($result_today);
$today_count = $today_stats['today_count'] ?? 0;

// Cek apakah tabel memiliki kolom dosis
$check_columns = "SHOW COLUMNS FROM obat";
$columns_result = mysqli_query($conn, $check_columns);
$has_dosis = false;
while($col = mysqli_fetch_assoc($columns_result)) {
    if ($col['Field'] == 'dosis') {
        $has_dosis = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat - Sistem Pengingat Minum Obat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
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
            border: none;
            cursor: pointer;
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
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .user-info:hover {
            background: rgba(255,255,255,0.15);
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
        
        /* Main Content Styles */
        .content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .content-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            border-left: 5px solid #e74c3c;
        }
        
        .content-header h2 {
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .content-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }
        
        /* Statistics Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }
        
        .icon-total {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .icon-dosis {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .icon-admin {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .icon-today {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }
        
        .stat-info {
            flex: 1;
        }
        
        .stat-title {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stat-desc {
            font-size: 0.85rem;
            color: #95a5a6;
        }
        
        /* Card Styles */
        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        /* Button Styles */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.25);
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(46, 204, 113, 0.35);
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-1px);
        }
        
        .btn-action-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        thead {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        thead th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tbody tr {
            border-bottom: 1px solid #f1f1f1;
            transition: all 0.3s ease;
        }
        
        tbody tr:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        tbody tr:last-child {
            border-bottom: none;
        }
        
        tbody td {
            padding: 16px 15px;
            color: #555;
            font-size: 0.95rem;
            vertical-align: middle;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tbody tr:hover:nth-child(even) {
            background-color: #f0f7ff;
        }
        
        .id-column {
            color: #7f8c8d;
            font-weight: 600;
            font-family: monospace;
        }
        
        .nama-column {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .date-column {
            color: #95a5a6;
            font-size: 0.9rem;
        }
        
        /* Dosis Badge */
        .dosis-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            background-color: rgba(52, 152, 219, 0.1);
            color: #2980b9;
            border: 1px solid rgba(52, 152, 219, 0.2);
        }
        
        /* Admin Badge */
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            background-color: rgba(46, 204, 113, 0.1);
            color: #27ae60;
            border: 1px solid rgba(46, 204, 113, 0.2);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #95a5a6;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.4;
            color: #e74c3c;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        /* Footer Styles */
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
        
        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .section-title {
            font-size: 1.4rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: #e74c3c;
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            border-left: 4px solid #27ae60;
            color: #27ae60;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid #c0392b;
            color: #c0392b;
        }
        
        .alert i {
            font-size: 1.2rem;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .content {
                padding: 20px;
            }
            
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .btn-action-group {
                flex-direction: column;
                gap: 5px;
            }
            
            .footer-info {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-left, .footer-right {
                text-align: center;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 15px 20px;
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .header-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .content-header h2 {
                font-size: 1.5rem;
            }
            
            .card {
                padding: 20px;
            }
            
            thead th, tbody td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1>
                    <i class="fas fa-pills"></i>
                    Data Obat
                </h1>
                <div class="breadcrumb">
                    <a href="../dashboard/">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <span>Data Obat</span>
                </div>
            </div>
            
             <div class="header-right">
                <a href="../index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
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
    
    <!-- Main Content -->
    <main class="content">
        <div class="content-header">
            <h2><i class="fas fa-pills"></i> Data Obat</h2>
            <p>Kelola data obat dalam sistem pengingat minum obat</p>
        </div>
        
        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon icon-total">
                    <i class="fas fa-pills"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">Total Obat</div>
                    <div class="stat-value"><?php echo $total_obat; ?></div>
                    <div class="stat-desc">Jumlah total obat terdaftar</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-dosis">
                    <i class="fas fa-prescription-bottle-alt"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">Dosis</div>
                    <div class="stat-value"><?php echo $has_dosis ? 'Tersedia' : 'Tidak ada'; ?></div>
                    <div class="stat-desc">Kolom dosis obat</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-admin">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">Admin Bertugas</div>
                    <?php 
                    // Hitung admin yang berbeda
                    $admin_query = "SELECT COUNT(DISTINCT id_admin) as admin_count FROM obat WHERE id_admin IS NOT NULL";
                    $admin_result = mysqli_query($conn, $admin_query);
                    $admin_count = mysqli_fetch_assoc($admin_result)['admin_count'] ?? 0;
                    ?>
                    <div class="stat-value"><?php echo $admin_count; ?></div>
                    <div class="stat-desc">Admin penanggung jawab</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-today">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">Hari Ini</div>
                    <div class="stat-value"><?php echo $today_count; ?></div>
                    <div class="stat-desc">Obat baru hari ini</div>
                </div>
            </div>
        </div>
        
        <!-- Main Card -->
        <div class="card">
            <div class="section-header">
                <div class="section-title">
                    <i class="fas fa-list"></i>
                    <span>Daftar Obat</span>
                </div>
                <a href="create.php" class="btn btn-add">
                    <i class="fas fa-plus-circle"></i> Tambah Obat Baru
                </a>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Obat</th>
                        <th>Nama Obat</th>
                        <?php if ($has_dosis): ?>
                            <th>Dosis</th>
                        <?php endif; ?>
                        <th>Aturan Pakai</th>
                        <th>Admin Penanggung Jawab</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($result, 0); // Reset pointer
                    while($row = mysqli_fetch_assoc($result)): 
                        // Validasi ID - gunakan id_obat jika ada, jika tidak gunakan id
                        $row_id = isset($row['id_obat']) ? $row['id_obat'] : (isset($row['id']) ? $row['id'] : 0);
                        $display_id = $row_id > 0 ? str_pad($row_id, 3, '0', STR_PAD_LEFT) : 'N/A';
                    ?>
                    <tr>
                        <td class="id-column">#<?php echo $display_id; ?></td>
                        <td class="nama-column">
                            <i class="fas fa-pills" style="margin-right: 8px; color: #e74c3c;"></i>
                            <?php echo htmlspecialchars($row['nama_obat'] ?? 'Tidak ada nama'); ?>
                        </td>
                        
                        <?php if ($has_dosis): ?>
                            <td>
                                <?php if (!empty($row['dosis'])): ?>
                                    <span class="dosis-badge">
                                        <i class="fas fa-prescription-bottle-alt" style="margin-right: 5px;"></i>
                                        <?php echo htmlspecialchars($row['dosis']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #95a5a6; font-style: italic;">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                        
                        <td>
                            <?php 
                            $aturan = $row['aturan_pakai'] ?? 'Tidak ada aturan';
                            $short_aturan = strlen($aturan) > 60 ? substr($aturan, 0, 60) . '...' : $aturan;
                            echo htmlspecialchars($short_aturan);
                            ?>
                        </td>
                        
                        <td>
                            <?php if (!empty($row['admin_nama'])): ?>
                                <span class="admin-badge">
                                    <i class="fas fa-user-shield"></i>
                                    <?php echo htmlspecialchars($row['admin_nama']); ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #95a5a6; font-style: italic;">
                                    <i class="fas fa-user-slash" style="margin-right: 5px;"></i>
                                    Belum ditetapkan
                                </span>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <div class="btn-action-group">
                                <?php if ($row_id > 0): ?>
                                    <a href="edit.php?id=<?php echo $row_id; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="index.php?delete=<?php echo $row_id; ?>" 
                                       onclick="return confirmDelete('Yakin hapus obat <?php echo addslashes($row['nama'] ?? 'ini'); ?>?')"
                                       class="btn btn-delete">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                <?php else: ?>
                                    <span style="color: #95a5a6; font-style: italic; font-size: 0.9rem;">ID tidak valid</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-pills"></i>
                <h3>Belum Ada Data Obat</h3>
                <p>Silakan tambah obat baru untuk memulai manajemen obat</p>
                <a href="create.php" class="btn btn-add" style="margin-top: 20px;">
                    <i class="fas fa-plus-circle"></i> Tambah Obat Pertama
                </a>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Statistics Footer -->
        <div style="text-align: center; margin-top: 30px; color: #95a5a6; font-size: 0.9rem;">
            <i class="fas fa-info-circle"></i>
            Total Obat: <strong><?php echo $total_obat; ?></strong> | 
            Sistem Pengingat Minum Obat © 2025 - Universitas Pelita Bangsa
        </div>
    </main>
    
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
                    <div class="footer-subtitle">Manajemen Data Obat - Dashboard Administrator</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        function confirmDelete(message) {
            return confirm(message + "\nTindakan ini tidak dapat dibatalkan.");
        }
        
        // Efek hover untuk tabel
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });
            
            // Efek hover untuk stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.1)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.05)';
                });
            });
        });
    </script>
</body>
</html>