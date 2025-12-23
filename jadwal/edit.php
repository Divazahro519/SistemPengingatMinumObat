<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

// Cek apakah ada parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=ID jadwal tidak valid");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data jadwal berdasarkan ID
$query_jadwal = "SELECT 
                    j.*,
                    p.nama as nama_pasien,
                    p.no_telepon,
                    o.nama_obat,
                    o.dosis as dosis_default
                 FROM jadwal_minum j
                 JOIN pasien p ON j.id_pasien = p.id_pasien
                 JOIN obat o ON j.id_obat = o.id_obat
                 WHERE j.id_jadwal = '$id'";
$result_jadwal = mysqli_query($conn, $query_jadwal);

if (mysqli_num_rows($result_jadwal) == 0) {
    header("Location: index.php?error=Jadwal tidak ditemukan");
    exit();
}

$schedule = mysqli_fetch_assoc($result_jadwal);

// Debug: Tampilkan data schedule untuk memastikan struktur
// echo "<pre>"; print_r($schedule); echo "</pre>";

// Ambil data pasien untuk dropdown
$query_pasien = "SELECT id_pasien, nama, no_telepon FROM pasien ORDER BY nama ASC";
$result_pasien = mysqli_query($conn, $query_pasien);
$patients = [];
while ($row = mysqli_fetch_assoc($result_pasien)) {
    $patients[] = $row;
}

// Ambil data obat untuk dropdown
$query_obat = "SELECT id_obat, nama_obat, dosis FROM obat ORDER BY nama_obat ASC";
$result_obat = mysqli_query($conn, $query_obat);
$medicines = [];
while ($row = mysqli_fetch_assoc($result_obat)) {
    $medicines[] = $row;
}

// Proses form submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pasien_id = mysqli_real_escape_string($conn, $_POST['pasien_id']);
    $obat_id = mysqli_real_escape_string($conn, $_POST['obat_id']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $dosis = mysqli_real_escape_string($conn, $_POST['dosis']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Validasi input
    if (empty($pasien_id) || empty($obat_id) || empty($waktu) || empty($dosis)) {
        $error = "Semua field yang wajib diisi harus dilengkapi!";
    } else {
        // Update query dengan kolom yang benar
        $query = "UPDATE jadwal_minum SET 
                  id_pasien = '$pasien_id', 
                  id_obat = '$obat_id', 
                  waktu_minum = '$waktu', 
                  dosis = '$dosis', 
                  catatan = '$catatan',
                  updated_at = NOW()
                  WHERE id_jadwal = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $success = "Jadwal berhasil diperbarui!";
            // Update data schedule setelah update
            $schedule['id_pasien'] = $pasien_id;
            $schedule['id_obat'] = $obat_id;
            $schedule['waktu_minum'] = $waktu;
            $schedule['dosis'] = $dosis;
            $schedule['catatan'] = $catatan;
        } else {
            $error = "Gagal memperbarui jadwal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Minum Obat - Sistem Pengingat Minum Obat</title>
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
            max-width: 1200px;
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
        
        /* Schedule Info */
        .schedule-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px 30px;
            margin: 20px 40px;
            border-radius: 10px;
            border-left: 5px solid var(--info);
        }
        
        .schedule-info h3 {
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-weight: 600;
            color: var(--primary);
        }
        
        /* Form Container */
        .form-container {
            padding: 40px;
        }
        
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            color: white;
            padding: 25px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .form-header h2 {
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-body {
            padding: 35px 30px;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 30px;
            gap: 30px;
        }
        
        .form-col {
            flex: 1;
            min-width: 300px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--primary);
            font-size: 1rem;
        }
        
        .form-label .required {
            color: var(--danger);
            margin-left: 4px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--warning);
            box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%232c3e50' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 45px;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-help {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 5px;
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
            background-color: #fde8e8;
            border-color: var(--danger);
            color: #c53030;
        }
        
        /* Button Styles */
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(243, 156, 18, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
            border: none;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
        }
        
        .btn-cancel {
            background: none;
            border: 2px solid #6c757d;
            color: #6c757d;
        }
        
        .btn-cancel:hover {
            background: #6c757d;
            color: white;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
        }
        
        .delete-btn {
            background: linear-gradient(135deg, var(--danger) 0%, #c0392b 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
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
            .form-row {
                flex-direction: column;
            }
            
            .form-col {
                min-width: 100%;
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
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .form-actions > div {
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 15px;
            }
            
            .content-header {
                padding: 20px;
            }
            
            .schedule-info {
                margin: 20px;
                padding: 15px;
            }
            
            .content-header h1 {
                font-size: 1.6rem;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-body {
                padding: 25px 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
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
            
            .form-header h2 {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .btn, .delete-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1><i class="fas fa-edit"></i> Edit Jadwal Minum Obat</h1>
                <div class="breadcrumb">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Jadwal Minum</a>
                    <span class="separator">/</span>
                    <span>Edit Jadwal</span>
                </div>
            </div>
            
            <div class="header-right">
                <a href="index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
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
            <h1><i class="fas fa-edit"></i> Edit Jadwal Minum Obat</h1>
            <p>Perbarui informasi jadwal minum obat untuk pasien</p>
        </div>
        
        <!-- Schedule Info -->
        <div class="schedule-info">
            <h3><i class="fas fa-info-circle"></i> Informasi Jadwal Saat Ini</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">ID Jadwal:</span>
                    <span class="info-value">#<?php echo htmlspecialchars($schedule['id_jadwal']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Pasien:</span>
                    <span class="info-value"><?php echo htmlspecialchars($schedule['nama_pasien']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Obat:</span>
                    <span class="info-value"><?php echo htmlspecialchars($schedule['nama_obat']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Waktu:</span>
                    <span class="info-value"><?php echo date('d M Y H:i', strtotime($schedule['waktu_minum'])); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Dibuat:</span>
                    <span class="info-value"><?php echo date('d M Y', strtotime($schedule['created_at'])); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Terakhir Diupdate:</span>
                    <span class="info-value">
                        <?php 
                        if (!empty($schedule['updated_at']) && $schedule['updated_at'] != '0000-00-00 00:00:00') {
                            echo date('d M Y H:i', strtotime($schedule['updated_at']));
                        } else {
                            echo 'Belum pernah diupdate';
                        }
                        ?>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Form Container -->
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-card">
                <div class="form-header">
                    <h2><i class="fas fa-edit"></i> Form Edit Jadwal Minum Obat</h2>
                </div>
                
                <div class="form-body">
                    <form method="POST" action="" id="jadwalForm">
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="pasien_id" class="form-label">
                                        Pasien <span class="required">*</span>
                                    </label>
                                    <select class="form-control" id="pasien_id" name="pasien_id" required>
                                        <option value="">-- Pilih Pasien --</option>
                                        <?php foreach ($patients as $patient): ?>
                                            <option value="<?php echo $patient['id_pasien']; ?>" 
                                                <?php echo ($patient['id_pasien'] == $schedule['id_pasien']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($patient['nama']); ?> 
                                                (<?php echo htmlspecialchars($patient['no_telepon']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Pilih pasien yang akan diberikan jadwal minum obat
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="obat_id" class="form-label">
                                        Obat <span class="required">*</span>
                                    </label>
                                    <select class="form-control" id="obat_id" name="obat_id" required>
                                        <option value="">-- Pilih Obat --</option>
                                        <?php foreach ($medicines as $medicine): ?>
                                            <option value="<?php echo $medicine['id_obat']; ?>"
                                                <?php echo ($medicine['id_obat'] == $schedule['id_obat']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($medicine['nama_obat']); ?> 
                                                - <?php echo htmlspecialchars($medicine['dosis']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Pilih obat yang akan diminum
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="waktu" class="form-label">
                                        Waktu Minum <span class="required">*</span>
                                    </label>
                                    <?php 
                                    $waktu_value = date('Y-m-d\TH:i', strtotime($schedule['waktu_minum']));
                                    if (isset($_POST['waktu'])) {
                                        $waktu_value = $_POST['waktu'];
                                    }
                                    ?>
                                    <input type="datetime-local" class="form-control" id="waktu" name="waktu" 
                                           value="<?php echo $waktu_value; ?>" required>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Tentukan tanggal dan waktu minum obat
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="dosis" class="form-label">
                                        Dosis <span class="required">*</span>
                                    </label>
                                    <?php 
                                    // Gunakan dosis dari jadwal_minum jika ada, jika tidak gunakan dosis default dari obat
                                    $dosis_value = isset($schedule['dosis']) && !empty($schedule['dosis']) 
                                        ? $schedule['dosis'] 
                                        : $schedule['dosis_default'];
                                    if (isset($_POST['dosis'])) {
                                        $dosis_value = $_POST['dosis'];
                                    }
                                    ?>
                                    <input type="text" class="form-control" id="dosis" name="dosis" 
                                           value="<?php echo htmlspecialchars($dosis_value); ?>" 
                                           placeholder="Contoh: 1 tablet, 10 ml, 2 kapsul" required>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Tentukan jumlah/dosis obat yang harus diminum
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="catatan" class="form-label">Catatan</label>
                                    <?php 
                                    $catatan_value = isset($schedule['catatan']) ? $schedule['catatan'] : '';
                                    if (isset($_POST['catatan'])) {
                                        $catatan_value = $_POST['catatan'];
                                    }
                                    ?>
                                    <textarea class="form-control" id="catatan" name="catatan" 
                                              placeholder="Tambahkan catatan atau instruksi khusus..." 
                                              rows="5"><?php echo htmlspecialchars($catatan_value); ?></textarea>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Catatan tambahan untuk pasien atau pengasuh
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <div>
                                <a href="javascript:void(0)" onclick="confirmDelete()" class="delete-btn">
                                    <i class="fas fa-trash"></i> Hapus Jadwal
                                </a>
                            </div>
                            <div>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Perbarui Jadwal
                                </button>
                            </div>
                        </div>
                    </form>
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
                    <div class="footer-subtitle">Manajemen Jadwal Minum - Dashboard Administrator</div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Auto-fill dosis berdasarkan obat yang dipilih
        document.getElementById('obat_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.text.includes('-')) {
                const dosisFromOption = selectedOption.text.split('-')[1].trim();
                const dosisInput = document.getElementById('dosis');
                // Hanya isi otomatis jika dosis kosong atau sesuai dengan yang lama
                if (!dosisInput.value || confirm('Apakah Anda ingin mengganti dosis dengan nilai dari obat yang dipilih?')) {
                    dosisInput.value = dosisFromOption;
                }
            }
        });
        
        // Form validation
        document.getElementById('jadwalForm').addEventListener('submit', function(e) {
            const requiredFields = ['pasien_id', 'obat_id', 'waktu', 'dosis'];
            let isValid = true;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--danger)';
                    isValid = false;
                } else {
                    field.style.borderColor = 'var(--border)';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
            }
        });
        
        // Confirm delete function
        function confirmDelete() {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?\n\nTindakan ini tidak dapat dibatalkan!')) {
                window.location.href = 'delete_jadwal.php?id=<?php echo $id; ?>';
            }
        }
        
        // Highlight current data
        document.addEventListener('DOMContentLoaded', function() {
            // Format waktu untuk display
            const waktuInput = document.getElementById('waktu');
            if (waktuInput) {
                const originalValue = '<?php echo date('Y-m-d\TH:i', strtotime($schedule['waktu_minum'])); ?>';
                const currentValue = waktuInput.value;
                
                if (originalValue !== currentValue) {
                    waktuInput.style.borderColor = 'var(--warning)';
                }
            }
        });
    </script>
</body>
</html>