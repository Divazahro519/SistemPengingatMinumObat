<?php
require_once '../config/session.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $user_id = $_SESSION['user_id'] ?? 1; // Default jika session tidak ada
    
    $query = "INSERT INTO pasien (nama, jenis_kelamin, tanggal_lahir, alamat, telepon, id_admin, created_at) 
              VALUES ('$nama', '$jenis_kelamin', '$tanggal_lahir', '$alamat', '$telepon', '$user_id', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Pasien berhasil ditambahkan!";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan pasien: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien - Sistem Pengingat Minum Obat</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .content-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            border-left: 5px solid #2ecc71;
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
        
        /* Form Styles */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-row {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 25px;
            }
        }
        
        .form-col {
            flex: 1;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }
        
        .form-label span {
            color: #e74c3c;
            margin-left: 3px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: #fdfdfd;
            color: #333;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
            background-color: white;
        }
        
        .form-control:hover {
            border-color: #bbb;
        }
        
        .form-control::placeholder {
            color: #95a5a6;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%237f8c8d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }
        
        .form-text {
            display: block;
            margin-top: 8px;
            font-size: 0.85rem;
            color: #7f8c8d;
        }
        
        .form-text i {
            margin-right: 5px;
            color: #3498db;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Button Styles */
        .btn {
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.25);
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(46, 204, 113, 0.35);
        }
        
        .btn-cancel {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }
        
        .btn-cancel:hover {
            background: linear-gradient(135deg, #7f8c8d, #6c7a7d);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(149, 165, 166, 0.25);
        }
        
        .btn-action-group {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }
        
        /* Alert Messages */
        .alert {
            padding: 18px 22px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            font-size: 1.3rem;
        }
        
        /* Form Icon */
        .form-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
        }
        
        .form-icon-wrapper {
            position: relative;
        }
        
        .form-icon-wrapper .form-control {
            padding-left: 50px;
        }
        
        /* Radio Button Styles */
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .radio-input {
            display: none;
        }
        
        .radio-custom {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            position: relative;
            transition: all 0.3s;
        }
        
        .radio-input:checked + .radio-custom {
            border-color: #2ecc71;
        }
        
        .radio-input:checked + .radio-custom::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background: #2ecc71;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .radio-label {
            color: #555;
            font-size: 0.95rem;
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
            
            .content {
                padding: 20px;
            }
            
            .content-header h2 {
                font-size: 1.5rem;
            }
            
            .card {
                padding: 20px;
            }
            
            .btn-action-group {
                flex-direction: column;
            }
            
            .btn {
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
        
        /* Form Validation */
        .is-invalid {
            border-color: #e74c3c !important;
        }
        
        .invalid-feedback {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Info Panel */
        .info-panel {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #3498db;
        }
        
        .info-panel h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-panel p {
            color: #7f8c8d;
            font-size: 0.95rem;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1>
                    <i class="fas fa-user-plus"></i>
                    Tambah Pasien Baru
                </h1>
                <div class="breadcrumb">
                    <a href="../dashboard/">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Data Pasien</a>
                    <span class="separator">/</span>
                    <span>Tambah Pasien</span>
                </div>
            </div>
            
            <div class="header-right">
                <a href="index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pasien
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
            <h2><i class="fas fa-user-plus"></i> Tambah Pasien Baru</h2>
            <p>Isi formulir di bawah untuk menambahkan data pasien baru ke sistem</p>
        </div>
        
        <!-- Info Panel -->
        <div class="info-panel">
            <h4><i class="fas fa-info-circle"></i> Informasi Penting</h4>
            <p>Pastikan semua data yang diisi sudah benar dan lengkap. Data pasien akan digunakan untuk pengingat minum obat dan manajemen perawatan kesehatan.</p>
        </div>
        
        <div class="card">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php 
                        echo $_SESSION['success']; 
                        unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" id="pasienForm">
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="nama" class="form-label">
                                    Nama Pasien <span>*</span>
                                </label>
                                <div class="form-icon-wrapper">
                                    <i class="fas fa-user form-icon"></i>
                                    <input type="text" id="nama" name="nama" 
                                           class="form-control" 
                                           placeholder="Masukkan nama lengkap pasien"
                                           required
                                           maxlength="100">
                                </div>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i> Nama lengkap sesuai dengan identitas
                                </small>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Jenis Kelamin <span>*</span>
                                </label>
                                <div class="radio-group">
                                    <label class="radio-option">
                                        <input type="radio" name="jenis_kelamin" value="L" class="radio-input" checked>
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">Laki-laki</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="jenis_kelamin" value="P" class="radio-input">
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">Perempuan</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="tanggal_lahir" class="form-label">
                                    Tanggal Lahir <span>*</span>
                                </label>
                                <div class="form-icon-wrapper">
                                    <i class="fas fa-calendar-alt form-icon"></i>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                                           class="form-control" 
                                           required
                                           max="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i> Format: DD/MM/YYYY
                                </small>
                            </div>
                        </div>
                        
                        <div class="form-col">
                            <div class="form-group">
                                <label for="telepon" class="form-label">
                                    No. Telepon/HP <span>*</span>
                                </label>
                                <div class="form-icon-wrapper">
                                    <i class="fas fa-phone form-icon"></i>
                                    <input type="text" id="telepon" name="telepon" 
                                           class="form-control" 
                                           placeholder="Contoh: 081234567890"
                                           required
                                           maxlength="15"
                                           pattern="[0-9]{10,15}">
                                </div>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i> Minimal 10 digit angka
                                </small>
                            </div>
                            
                            <div class="form-group">
                                <label for="alamat" class="form-label">
                                    Alamat Lengkap <span>*</span>
                                </label>
                                <div class="form-icon-wrapper">
                                    <i class="fas fa-map-marker-alt form-icon" style="top: 20px;"></i>
                                    <textarea id="alamat" name="alamat" 
                                              class="form-control" 
                                              placeholder="Masukkan alamat lengkap pasien"
                                              required
                                              maxlength="500"></textarea>
                                </div>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i> Cantumkan nama jalan, RT/RW, kelurahan, kecamatan, dan kota
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="btn-action-group">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save"></i> Simpan Data Pasien
                        </button>
                        <a href="index.php" class="btn btn-cancel">
                            <i class="fas fa-times"></i> Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px; color: #95a5a6; font-size: 0.9rem;">
            <i class="fas fa-info-circle"></i>
            Semua field yang ditandai dengan <span style="color: #e74c3c;">*</span> wajib diisi.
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
                    <div class="footer-subtitle">Form Tambah Pasien Baru</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Form validation
        document.getElementById('pasienForm').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const tanggalLahir = document.getElementById('tanggal_lahir').value;
            const telepon = document.getElementById('telepon').value.trim();
            const alamat = document.getElementById('alamat').value.trim();
            
            // Reset error states
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            let isValid = true;
            
            // Validate nama
            if (nama === '') {
                document.getElementById('nama').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate tanggal lahir
            if (tanggalLahir === '') {
                document.getElementById('tanggal_lahir').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate telepon
            const teleponRegex = /^[0-9]{10,15}$/;
            if (telepon === '' || !teleponRegex.test(telepon)) {
                document.getElementById('telepon').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate alamat
            if (alamat === '') {
                document.getElementById('alamat').classList.add('is-invalid');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap periksa kembali data yang diisi! Pastikan semua field wajib terisi dengan benar.');
            }
        });
        
        // Real-time validation
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
                
                // Special validation for phone number
                if (this.id === 'telepon') {
                    const teleponRegex = /^[0-9]{10,15}$/;
                    if (this.value.trim() !== '' && !teleponRegex.test(this.value.trim())) {
                        this.classList.add('is-invalid');
                    }
                }
            });
            
            input.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    this.classList.remove('is-invalid');
                }
            });
        });
        
        // Set max date for tanggal lahir to today
        document.getElementById('tanggal_lahir').max = new Date().toISOString().split('T')[0];
        
        // Format tanggal untuk tampilan yang lebih baik
        document.getElementById('tanggal_lahir').addEventListener('focus', function() {
            this.type = 'date';
        });
        
        document.getElementById('tanggal_lahir').addEventListener('blur', function() {
            if (!this.value) {
                this.type = 'text';
            }
        });
        
        // Format phone number
        document.getElementById('telepon').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>