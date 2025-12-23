<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_obat = intval($_GET['id']);
}

// Debug: Tampilkan ID yang diterima
// echo "<p>Debug: ID yang diterima = $id_obat</p>";

if ($id_obat <= 0) {
    // Tampilkan pesan error lebih informatif
    echo '<div style="padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;">';
    echo '<h3>Error: ID Obat Tidak Valid</h3>';
    echo '<p>Parameter ID yang diterima: ' . htmlspecialchars($_GET['id'] ?? 'tidak ada') . '</p>';
    echo '<p>ID setelah konversi: ' . $id_obat . '</p>';
    echo '<p><a href="index.php" style="color: #721c24; text-decoration: underline;">Kembali ke Daftar Obat</a></p>';
    echo '</div>';
    exit();
}

// Get medicine data
$query = "SELECT o.*, a.nama as admin_nama 
          FROM obat o 
          LEFT JOIN admin a ON o.id_admin = a.id_admin 
          WHERE o.id_obat = $id_obat";
$result = mysqli_query($conn, $query);

// Debug: Tampilkan query yang dijalankan
// echo "<p>Debug: Query = $query</p>";

if (!$result) {
    echo '<div style="padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;">';
    echo '<h3>Error: Query Database Gagal</h3>';
    echo '<p>Error: ' . mysqli_error($conn) . '</p>';
    echo '<p><a href="index.php" style="color: #721c24; text-decoration: underline;">Kembali ke Daftar Obat</a></p>';
    echo '</div>';
    exit();
}

if (mysqli_num_rows($result) == 0) {
    echo '<div style="padding: 20px; background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px;">';
    echo '<h3>Data Tidak Ditemukan</h3>';
    echo '<p>Obat dengan ID ' . $id_obat . ' tidak ditemukan dalam database.</p>';
    echo '<p><a href="index.php" style="color: #856404; text-decoration: underline;">Kembali ke Daftar Obat</a></p>';
    echo '</div>';
    exit();
}

$medicine = mysqli_fetch_assoc($result);

// Debug: Tampilkan data yang ditemukan
// echo "<pre>Medicine data: ";
// print_r($medicine);
// echo "</pre>";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $nama_obat = mysqli_real_escape_string($conn, $_POST['nama_obat'] ?? '');
    $dosis = mysqli_real_escape_string($conn, $_POST['dosis'] ?? '');
    $aturan_pakai = mysqli_real_escape_string($conn, $_POST['aturan_pakai'] ?? '');
    $id_admin = intval($_POST['id_admin'] ?? $user_id);
    
    // Validasi input
    if (empty($nama_obat) || empty($aturan_pakai)) {
        $error = "Nama obat dan aturan pakai harus diisi!";
    } else {
        // Update data obat
        $query = "UPDATE obat SET 
                  nama_obat = '$nama_obat', 
                  dosis = '$dosis', 
                  aturan_pakai = '$aturan_pakai', 
                  id_admin = $id_admin 
                  WHERE id_obat = $id_obat";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Obat <strong>" . htmlspecialchars($nama_obat) . "</strong> berhasil diperbarui!";
            header("Location: index.php");
            exit();
        } else {
            $error = "Gagal memperbarui obat: " . mysqli_error($conn);
        }
    }
    
    // Reload data after update attempt
    $result = mysqli_query($conn, "SELECT o.*, a.nama as admin_nama FROM obat o LEFT JOIN admin a ON o.id_admin = a.id_admin WHERE o.id_obat = $id_obat");
    $medicine = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat - Sistem Pengingat Minum Obat</title>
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
        
        .page-title {
            font-size: 1.6rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        
        .page-title i {
            color: #3498db;
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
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
            border-left: 4px solid #27ae60;
            color: #27ae60;
        }
        
        .alert i {
            font-size: 1.2rem;
        }
        
        /* Card Styles */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #27ae60, #27ae60);
            color: white;
            padding: 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .card-header h3 {
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        
        .card-body {
            padding: 30px;
        }
        
        /* Medicine Info Box */
        .medicine-info {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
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
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-label i {
            color: #3498db;
        }
        
        .info-value {
            color: #495057;
            font-size: 1rem;
            padding-left: 28px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 1rem;
        }
        
        .form-label i {
            color: #3498db;
            margin-right: 8px;
            width: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-control.error {
            border-color: #27ae60
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }
        
        .form-text {
            display: block;
            margin-top: 6px;
            color: #7f8c8d;
            font-size: 0.85rem;
        }
        
        .required::after {
            content: " *";
            color: #27ae60;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Input Group */
        .input-group {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            z-index: 10;
        }
        
        .input-icon + .form-control {
            padding-left: 40px;
        }
        
        /* Admin Info Box */
        .admin-info-box {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .admin-info-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .admin-info-value {
            color: #495057;
            font-size: 1rem;
        }
        
        /* Button Styles */
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #27ae60, #27ae60);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.25);
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(243, 156, 18, 0.35);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
            transform: translateY(-2px);
        }
        
        /* Button Group */
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid #e9ecef;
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
        
        /* Info Footer */
        .info-footer {
            text-align: center;
            margin-top: 30px;
            color: #95a5a6;
            font-size: 0.9rem;
            padding: 15px;
            border-top: 1px solid #e9ecef;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .main-header {
                padding: 15px 20px;
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .header-left {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .header-right {
                justify-content: space-between;
                width: 100%;
            }
            
            .content {
                padding: 0 15px;
                margin: 20px auto;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .card-header {
                padding: 15px 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .button-group .btn {
                width: 100%;
                justify-content: center;
            }
            
            .footer-info {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-left, .footer-right {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1 class="page-title">
                    <i class="fas fa-pills"></i>
                    Edit Data Obat
                </h1>
                <div class="breadcrumb">
                    <a href="../dashboard/">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Data Obat</a>
                    <span class="separator">/</span>
                    <span>Edit Data</span>
                </div>
            </div>
            
            <div class="header-right">
                <a href="index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <div class="user-info">
                    <div class="user-avatar"><?php echo isset($user_name) ? strtoupper(substr($user_name, 0, 1)) : 'A'; ?></div>
                    <div class="user-details">
                        <div class="user-name"><?php echo isset($user_name) ? htmlspecialchars($user_name) : 'Administrator'; ?></div>
                        <div class="user-role"><?php echo isset($user_role) ? htmlspecialchars($user_role) : 'Admin Farmasi'; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="content">
        <!-- Alert Messages -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-edit"></i>
                    Form Edit Data Obat
                </h3>
            </div>
            
            <div class="card-body">
                <!-- Medicine Information -->
                <div class="medicine-info">
                    <h4 style="color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-info-circle" style="color: #3498db;"></i>
                        Informasi Obat
                    </h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-hashtag"></i> ID Obat
                            </div>
                            <div class="info-value">
                                <strong>#<?php echo str_pad($medicine['id_obat'], 3, '0', STR_PAD_LEFT); ?></strong>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-calendar-plus"></i> Dibuat
                            </div>
                            <div class="info-value">
                                <?php echo date('d/m/Y H:i', strtotime($medicine['created_at'])); ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user-shield"></i> Admin Pembuat
                            </div>
                            <div class="info-value">
                                <?php echo !empty($medicine['admin_nama']) ? htmlspecialchars($medicine['admin_nama']) : '<span style="color: #95a5a6;">Tidak diketahui</span>'; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="" id="formEditObat" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-pills"></i>
                            Nama Obat
                        </label>
                        <div class="input-group">
                            <span class="input-icon">
                                <i class="fas fa-medkit"></i>
                            </span>
                            <input type="text" 
                                   class="form-control <?php echo !empty($error) && empty($_POST['nama_obat']) ? 'error' : ''; ?>" 
                                   id="nama_obat" 
                                   name="nama_obat" 
                                   placeholder="Masukkan nama obat lengkap"
                                   value="<?php echo isset($_POST['nama_obat']) ? htmlspecialchars($_POST['nama_obat']) : htmlspecialchars($medicine['nama_obat']); ?>"
                                   required>
                        </div>
                        <div class="form-text">
                            Contoh: Paracetamol, Amoxicillin, Vitamin C
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-prescription-bottle-alt"></i>
                            Dosis
                        </label>
                        <div class="input-group">
                            <span class="input-icon">
                                <i class="fas fa-weight"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   id="dosis" 
                                   name="dosis" 
                                   placeholder="Masukkan dosis obat"
                                   value="<?php echo isset($_POST['dosis']) ? htmlspecialchars($_POST['dosis']) : (!empty($medicine['dosis']) ? htmlspecialchars($medicine['dosis']) : ''); ?>">
                        </div>
                        <div class="form-text">
                            Contoh: 500 mg, 10 mg, 5 ml, 1 tablet
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-file-medical"></i>
                            Aturan Pakai
                        </label>
                        <div class="input-group">
                            <span class="input-icon">
                                <i class="fas fa-sticky-note"></i>
                            </span>
                            <textarea class="form-control <?php echo !empty($error) && empty($_POST['aturan_pakai']) ? 'error' : ''; ?>" 
                                      id="aturan_pakai" 
                                      name="aturan_pakai" 
                                      placeholder="Masukkan aturan pakai yang jelas"
                                      rows="4"
                                      required><?php echo isset($_POST['aturan_pakai']) ? htmlspecialchars($_POST['aturan_pakai']) : htmlspecialchars($medicine['aturan_pakai']); ?></textarea>
                        </div>
                        <div class="form-text">
                            Contoh: 3 kali sehari 1 tablet setelah makan, 1 kali sehari sebelum tidur
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user-shield"></i>
                            Admin Penanggung Jawab (Update)
                        </label>
                        <div class="admin-info-box">
                            <div class="admin-info-label">
                                <i class="fas fa-user-edit"></i>
                                Diperbarui oleh:
                            </div>
                            <div class="admin-info-value">
                                <strong><?php echo isset($user_name) ? htmlspecialchars($user_name) : 'Administrator'; ?></strong> 
                                <small style="color: #6c757d;">(<?php echo isset($user_role) ? htmlspecialchars($user_role) : 'Admin Farmasi'; ?>)</small>
                            </div>
                        </div>
                        <input type="hidden" name="id_admin" value="<?php echo isset($user_id) ? $user_id : 1; ?>">
                    </div>
                    
                    <div class="button-group">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-warning" id="btnSubmit">
                            <i class="fas fa-save"></i> Perbarui Data Obat
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Info Footer -->
        <div class="info-footer">
            <i class="fas fa-info-circle"></i>
            Sistem Pengingat Minum Obat - Form Edit Data Obat © <?php echo date('Y'); ?>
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
                    <div class="footer-subtitle">Form Edit Data Obat - Dashboard Administrator</div>
                </div>
            </div>
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Form Validation
        function validateForm() {
            const namaInput = document.getElementById('nama_obat');
            const aturanInput = document.getElementById('aturan_pakai');
            const btnSubmit = document.getElementById('btnSubmit');
            let isValid = true;
            
            // Reset error states
            namaInput.classList.remove('error');
            aturanInput.classList.remove('error');
            
            // Validate required fields
            if (!namaInput.value.trim()) {
                namaInput.classList.add('error');
                isValid = false;
            }
            
            if (!aturanInput.value.trim()) {
                aturanInput.classList.add('error');
                isValid = false;
            }
            
            if (!isValid) {
                alert('Harap lengkapi semua field yang wajib diisi!');
                return false;
            }
            
            // Disable submit button to prevent double submission
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            
            // Show confirmation
            const namaObat = namaInput.value;
            return confirm(`Apakah data obat "${namaObat}" sudah benar?\nKlik OK untuk memperbarui.`);
        }
        
        // Form reset handler
        document.getElementById('formEditObat').addEventListener('reset', function() {
            setTimeout(() => {
                // Clear error states
                document.querySelectorAll('.form-control.error').forEach(input => {
                    input.classList.remove('error');
                });
                
                // Enable submit button if it was disabled
                const btnSubmit = document.getElementById('btnSubmit');
                if (btnSubmit.disabled) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = '<i class="fas fa-save"></i> Perbarui Data Obat';
                }
            }, 0);
        });
    </script>
</body>
</html>