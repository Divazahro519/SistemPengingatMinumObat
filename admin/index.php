<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

// Mendapatkan base URL atau menentukan direktori base
$base_url = '/sistem_pengingat_obat'; // Sesuaikan dengan struktur folder Anda
$dashboard_url = $base_url . '/dashboard';
$admin_base_url = $base_url . '/admin';

$query = "SELECT * FROM admin ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin - Sistem Pengingat Minum Obat</title>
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
            border-left: 5px solid #3498db;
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
            padding: 10px 18px;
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
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-1px);
        }
        
        .btn-action-group {
            display: flex;
            gap: 8px;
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
            background: linear-gradient(135deg, #3498db, #2980b9);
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
        
        .username-column {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .date-column {
            color: #95a5a6;
            font-size: 0.9rem;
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
            color: #3498db;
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
            color: #3498db;
        }
        
        /* Statistics */
        .stats-container {
            text-align: center;
            margin-top: 30px;
            color: #95a5a6;
            font-size: 0.95rem;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #eaeaea;
        }
        
        .stats-container i {
            color: #3498db;
            margin-right: 8px;
        }
        
        .stats-container strong {
            color: #2c3e50;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1>
                    <i class="fas fa-user-shield"></i>
                    Manajemen Admin
                </h1>
                <div class="breadcrumb">
                    <a href="<?php echo $dashboard_url; ?>/">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <span>Manajemen Admin</span>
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
            <h2><i class="fas fa-user-shield"></i> Manajemen Admin</h2>
            <p>Kelola data administrator sistem pengingat minum obat</p>
        </div>
        
        <div class="card">
            <div class="section-header">
                <div class="section-title">
                    <i class="fas fa-users-cog"></i>
                    <span>Daftar Administrator</span>
                </div>
                <a href="create.php" class="btn btn-add">
                    <i class="fas fa-plus-circle"></i> Tambah Admin Baru
                </a>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="id-column">#<?php echo str_pad($row['id_admin'], 3, '0', STR_PAD_LEFT); ?></td>
                        <td class="username-column">
                            <i class="fas fa-user-circle" style="margin-right: 8px; color: #3498db;"></i>
                            <?php echo htmlspecialchars($row['username']); ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                        <td class="date-column">
                            <i class="far fa-calendar-alt" style="margin-right: 8px;"></i>
                            <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                        </td>
                        <td>
                            <div class="btn-action-group">
                                <a href="edit.php?id=<?php echo $row['id_admin']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete.php?id=<?php echo $row['id_admin']; ?>" 
                                   onclick="return confirmDelete('Yakin hapus admin <?php echo addslashes($row['nama']); ?>?')"
                                   class="btn btn-delete">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-slash"></i>
                <h3>Belum Ada Data Admin</h3>
                <p>Silakan tambah admin baru untuk memulai pengelolaan sistem</p>
                <a href="create.php" class="btn btn-add" style="margin-top: 20px;">
                    <i class="fas fa-plus-circle"></i> Tambah Admin Pertama
                </a>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="stats-container">
            <i class="fas fa-info-circle"></i>
            Total Admin: <strong><?php echo mysqli_num_rows($result); ?></strong> | 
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
                    <div class="footer-subtitle">Manajemen Admin - Dashboard Administrator</div>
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
        });
    </script>
</body>
</html>