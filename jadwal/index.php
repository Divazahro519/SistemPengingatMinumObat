<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

// Query untuk mendapatkan data jadwal minum dari database
// Asumsi struktur tabel:
// jadwal_minum: id_jadwal, id_pasien, id_obat, waktu_minum, created_at
// pasien: id_pasien, nama, no_telepon
// obat: id_obat, nama_obat, dosis

$query = "SELECT 
            j.id_jadwal,
            j.id_pasien,
            j.waktu_minum,
            p.nama as nama_pasien,
            p.no_telepon,
            o.nama_obat,
            o.dosis
          FROM jadwal_minum j
          JOIN pasien p ON j.id_pasien = p.id_pasien
          JOIN obat o ON j.id_obat = o.id_obat
          ORDER BY j.waktu_minum ASC";
$result = mysqli_query($conn, $query);

// Hitung statistik
// Karena tidak ada kolom status, kita akan hitung berdasarkan waktu
$query_stats = "SELECT 
                 COUNT(*) as total_jadwal
               FROM jadwal_minum 
               WHERE DATE(waktu_minum) = CURDATE()";
$stats_result = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($stats_result);

// Hitung berdasarkan waktu untuk simulasi status
date_default_timezone_set('Asia/Jakarta');
$current_time = date('H:i');
$current_date = date('Y-m-d');

// Query untuk menghitung jadwal hari ini
$query_today = "SELECT COUNT(*) as total_hari_ini FROM jadwal_minum WHERE DATE(waktu_minum) = CURDATE()";
$result_today = mysqli_query($conn, $query_today);
$today_stats = mysqli_fetch_assoc($result_today);

// Query untuk menghitung pasien
$query_pasien = "SELECT COUNT(*) as total_pasien FROM pasien";
$pasien_result = mysqli_query($conn, $query_pasien);
$pasien_stats = mysqli_fetch_assoc($pasien_result);

// Untuk simulasi status, kita akan hitung secara manual
// Anda bisa menyesuaikan ini dengan logika bisnis Anda
$selesai_count = 0;
$menunggu_count = 0;
$terlewat_count = 0;

if ($result && mysqli_num_rows($result) > 0) {
    mysqli_data_seek($result, 0); // Reset pointer result
    while ($row = mysqli_fetch_assoc($result)) {
        $jadwal_time = date('H:i', strtotime($row['waktu_minum']));
        $jadwal_date = date('Y-m-d', strtotime($row['waktu_minum']));
        
        // Logika sederhana untuk menentukan status
        if ($jadwal_date < $current_date) {
            $terlewat_count++;
        } elseif ($jadwal_date == $current_date) {
            if ($jadwal_time < $current_time) {
                $selesai_count++;
            } else {
                $menunggu_count++;
            }
        } else {
            $menunggu_count++;
        }
    }
    mysqli_data_seek($result, 0); // Reset pointer lagi untuk loop nanti
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengingat Minum Obat - Jadwal Minum</title>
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
        }
        
        /* Content Header */
        .content-header {
            background: #f8f9fa;
            padding: 20px 30px;
            border-bottom: 1px solid var(--border);
        }
        
        .content-header h1 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .content-header p {
            color: #6c757d;
            font-size: 1rem;
        }
        
        /* Stats Row */
        .stats-row {
            display: flex;
            background: #f8f9fa;
            padding: 15px 30px;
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
        
        /* Search and Filter */
        .search-filter {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: white;
            border-bottom: 1px solid var(--border);
        }
        
        .search-box {
            flex: 1;
            max-width: 400px;
        }
        
        .search-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--secondary);
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #219653 100%);
            color: white;
            border: none;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c0392b 100%);
            color: white;
            border: none;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        
        /* Table Container */
        .table-container {
            padding: 0 30px 30px 30px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .table th {
            background: #f8f9fa;
            color: var(--primary);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid var(--border);
        }
        
        .table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            color: var(--dark);
        }
        
        .table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-selesai {
            background: #d1f7c4;
            color: var(--success);
        }
        
        .status-menunggu {
            background: #ffeaa7;
            color: var(--warning);
        }
        
        .status-terlewat {
            background: #ffcccc;
            color: var(--danger);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        
        /* Modal untuk konfirmasi delete */
        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--danger);
        }
        
        .modal-body {
            margin-bottom: 25px;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 15px;
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .header-left, .header-right {
                width: 100%;
                justify-content: center;
            }
            
            .search-filter {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            .table-container {
                padding: 0 15px 15px 15px;
                overflow-x: auto;
            }
            
            .table {
                min-width: 800px;
            }
            
            .modal-content {
                width: 95%;
                margin: 20% auto;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1><i class="fas fa-calendar-day"></i> Jadwal Minum Obat</h1>
                <div class="breadcrumb">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <span>Jadwal Minum Obat</span>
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
    
    <!-- Main Container -->
    <div class="main-container">
        <!-- Content Header -->
        <div class="content-header">
            <h1><i class="fas fa-calendar-day"></i> Jadwal Minum Obat</h1>
            <p>Kelola dan pantau jadwal minum obat pasien dengan mudah</p>
        </div>
        
        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-user-injured"></i> Total Pasien</div>
                <div class="stat-value"><?php echo $pasien_stats['total_pasien'] ?? '0'; ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-calendar-check"></i> Jadwal Hari Ini</div>
                <div class="stat-value"><?php echo $today_stats['total_hari_ini'] ?? '0'; ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-check-circle"></i> Telah Minum</div>
                <div class="stat-value"><?php echo $selesai_count; ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-clock"></i> Menunggu</div>
                <div class="stat-value"><?php echo $menunggu_count; ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label"><i class="fas fa-times-circle"></i> Terlewat</div>
                <div class="stat-value"><?php echo $terlewat_count; ?></div>
            </div>
        </div>
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Cari jadwal minum berdasarkan nama pasien, obat, atau waktu..." id="searchInput">
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary" id="filterBtn">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="create.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Jadwal
                </a>
                <button class="btn btn-primary" id="printBtn">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
        
        <!-- Table Container -->
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>PASIEN</th>
                        <th>OBAT</th>
                        <th>DOSIS</th>
                        <th>WAKTU</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($result) && mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php 
                            // Tentukan status berdasarkan waktu
                            $jadwal_time = date('H:i', strtotime($row['waktu_minum']));
                            $jadwal_date = date('Y-m-d', strtotime($row['waktu_minum']));
                            
                            $status_class = 'status-menunggu';
                            $status_icon = 'fa-clock';
                            $status_text = 'Menunggu';
                            
                            if ($jadwal_date < $current_date) {
                                $status_class = 'status-terlewat';
                                $status_icon = 'fa-times-circle';
                                $status_text = 'Terlewat';
                            } elseif ($jadwal_date == $current_date) {
                                if ($jadwal_time < $current_time) {
                                    $status_class = 'status-selesai';
                                    $status_icon = 'fa-check-circle';
                                    $status_text = 'Selesai';
                                } else {
                                    $status_class = 'status-menunggu';
                                    $status_icon = 'fa-clock';
                                    $status_text = 'Menunggu';
                                }
                            }
                            
                            // Format waktu untuk tampilan
                            $waktu_tampil = date('H:i', strtotime($row['waktu_minum']));
                            $tanggal_tampil = date('d M Y', strtotime($row['waktu_minum']));
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nama_pasien']); ?></strong><br>
                                    <small>#<?php echo $row['id_pasien']; ?> | <?php echo htmlspecialchars($row['no_telepon']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['nama_obat']); ?></td>
                                <td><?php echo htmlspecialchars($row['dosis']); ?></td>
                                <td>
                                    <?php echo $waktu_tampil; ?><br>
                                    <small><?php echo $tanggal_tampil; ?></small>
                                </td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><i class="fas <?php echo $status_icon; ?>"></i> <?php echo $status_text; ?></span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $row['id_jadwal']; ?>" class="btn btn-primary btn-icon btn-small">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-icon btn-small" onclick="confirmDelete(<?php echo $row['id_jadwal']; ?>, '<?php echo htmlspecialchars($row['nama_pasien']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px;">
                                <p style="color: #6c757d; font-style: italic;">Tidak ada data jadwal minum obat.</p>
                                <a href="create.php" class="btn btn-success" style="margin-top: 10px;">
                                    <i class="fas fa-plus"></i> Tambah Jadwal Pertama
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus jadwal ini?</p>
                <p id="deleteMessage"></p>
                <p><strong>Data yang dihapus tidak dapat dikembalikan.</strong></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="closeModal()">Batal</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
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
                    <div class="footer-subtitle">Manajemen Jadwal Minum - Dashboard Administrator</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Variabel global untuk menyimpan ID yang akan dihapus
        let deleteId = null;
        
        // Fungsi untuk membuka modal konfirmasi hapus
        function confirmDelete(id, namaPasien) {
            deleteId = id;
            document.getElementById('deleteMessage').textContent = `Jadwal untuk pasien: ${namaPasien}`;
            document.getElementById('deleteModal').style.display = 'block';
        }
        
        // Fungsi untuk menutup modal
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }
        
        // Fungsi untuk menghapus data
        function deleteSchedule() {
            if (deleteId) {
                // Kirim request AJAX untuk menghapus
                fetch(`delete_jadwal.php?id=${deleteId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${deleteId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Jadwal berhasil dihapus!');
                        location.reload(); // Reload halaman
                    } else {
                        alert('Gagal menghapus jadwal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus jadwal.');
                });
            }
            closeModal();
        }
        
        // Event listener untuk tombol hapus di modal
        document.getElementById('confirmDeleteBtn').addEventListener('click', deleteSchedule);
        
        // Fungsi untuk pencarian real-time
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // Fungsi untuk tombol filter
        document.getElementById('filterBtn').addEventListener('click', function() {
            alert('Fitur filter akan segera tersedia!');
        });
        
        // Fungsi untuk tombol cetak
        document.getElementById('printBtn').addEventListener('click', function() {
            window.print();
        });
        
        // Tutup modal jika mengklik di luar modal
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>