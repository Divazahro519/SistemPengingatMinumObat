<?php
require_once '../config/session.php';
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
$query = "SELECT * FROM admin WHERE id_admin = $id";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

if (!$admin) {
    $_SESSION['error'] = "Admin tidak ditemukan!";
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];
    
    // Cek apakah username sudah digunakan oleh admin lain
    $check_query = "SELECT * FROM admin WHERE username = '$username' AND id_admin != $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Username sudah digunakan oleh admin lain!";
    } else {
        // Update data dengan hashing password jika diisi
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE admin SET 
                      username = '$username', 
                      nama = '$nama',
                      password = '$hashed_password',
                      updated_at = NOW()
                      WHERE id_admin = $id";
        } else {
            $query = "UPDATE admin SET 
                      username = '$username', 
                      nama = '$nama',
                      updated_at = NOW()
                      WHERE id_admin = $id";
        }
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Data admin berhasil diperbarui!";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin - Sistem Pengingat Minum Obat</title>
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
            border-left: 5px solid #f39c12;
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
        
        /* Admin Info Card */
        .admin-info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #3498db;
        }
        
        .admin-info-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .admin-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .admin-details {
            flex: 1;
        }
        
        .admin-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .admin-username {
            color: #7f8c8d;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .admin-meta {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            font-size: 0.9rem;
            color: #95a5a6;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .meta-item i {
            color: #3498db;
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
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: #fdfdfd;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #f39c12;
            box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
            background-color: white;
        }
        
        .form-control:hover {
            border-color: #bbb;
        }
        
        .form-text {
            display: block;
            margin-top: 6px;
            font-size: 0.85rem;
            color: #7f8c8d;
        }
        
        .form-required {
            color: #e74c3c;
            margin-left: 3px;
        }
        
        /* Button Styles */
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.25);
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(243, 156, 18, 0.35);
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
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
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
        
        /* Form Container */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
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
            
            .admin-info-header {
                flex-direction: column;
                text-align: center;
            }
            
            .admin-meta {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn-action-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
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
        
        /* Toggle Password */
        .password-wrapper {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7f8c8d;
            cursor: pointer;
            padding: 5px;
            font-size: 0.9rem;
        }
        
        .toggle-password:hover {
            color: #3498db;
        }
        
        /* Form Sections */
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .form-section-title {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f39c12;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1>
                    <i class="fas fa-edit"></i>
                    Edit Admin
                </h1>
                <div class="breadcrumb">
                    <a href="../dashboard/">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Manajemen Admin</a>
                    <span class="separator">/</span>
                    <span>Edit Admin #<?php echo str_pad($admin['id_admin'], 3, '0', STR_PAD_LEFT); ?></span>
                </div>
            </div>
            
            <div class="header-right">
                <a href="index.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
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
            <h2><i class="fas fa-edit"></i> Edit Admin</h2>
            <p>Perbarui data administrator sistem</p>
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
            
            <!-- Admin Information -->
            <div class="admin-info-card">
                <div class="admin-info-header">
                    <div class="admin-avatar">
                        <?php echo strtoupper(substr($admin['nama'], 0, 1)); ?>
                    </div>
                    <div class="admin-details">
                        <div class="admin-name"><?php echo htmlspecialchars($admin['nama']); ?></div>
                        <div class="admin-username">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($admin['username']); ?>
                        </div>
                        <div class="admin-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                Dibuat: <?php echo date('d M Y', strtotime($admin['created_at'])); ?>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user-shield"></i>
                                ID: #<?php echo str_pad($admin['id_admin'], 3, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Edit Form -->
            <div class="form-container">
                <form method="POST" id="editForm">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user-cog"></i> Informasi Akun
                        </div>
                        
                        <div class="form-group">
                            <label for="username" class="form-label">
                                Username <span class="form-required">*</span>
                            </label>
                            <input type="text" id="username" name="username" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($admin['username']); ?>"
                                   placeholder="Masukkan username baru"
                                   required
                                   maxlength="50">
                            <small class="form-text">
                                <i class="fas fa-info-circle"></i> Username harus unik dan tidak mengandung spasi
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="form-required">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($admin['nama']); ?>"
                                   placeholder="Masukkan nama lengkap"
                                   required
                                   maxlength="100">
                            <small class="form-text">
                                <i class="fas fa-user"></i> Nama lengkap administrator
                            </small>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-key"></i> Keamanan
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="form-label">
                                Password Baru
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" 
                                       class="form-control" 
                                       placeholder="Kosongkan jika tidak ingin mengubah password"
                                       minlength="6">
                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="form-text">
                                <i class="fas fa-shield-alt"></i> Isi hanya jika ingin mengubah password. Minimal 6 karakter.
                            </small>
                            <div id="passwordStrength" class="password-strength" style="margin-top: 8px; height: 4px; background-color: #eee; border-radius: 2px; display: none;">
                                <div id="strengthMeter" class="strength-meter" style="height: 100%; width: 0%; transition: width 0.3s;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="btn-action-group">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save"></i> Simpan Perubahan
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
            Pastikan data yang diubah sudah benar sebelum disimpan.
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
                    <div class="footer-subtitle">Form Edit Admin</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.toggle-password i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleButton.className = 'fas fa-eye';
            }
        }
        
        // Password strength checker
        function checkPasswordStrength(password) {
            const meter = document.getElementById('strengthMeter');
            const container = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length === 0) {
                container.style.display = 'none';
                meter.className = 'strength-meter';
                meter.style.width = '0%';
                return;
            }
            
            container.style.display = 'block';
            
            // Check password length
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            
            // Check for mixed case
            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) strength++;
            
            // Check for numbers
            if (password.match(/([0-9])/)) strength++;
            
            // Check for special characters
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) strength++;
            
            // Update strength meter
            meter.className = 'strength-meter';
            switch(strength) {
                case 0:
                case 1:
                    meter.style.backgroundColor = '#e74c3c';
                    meter.style.width = '25%';
                    break;
                case 2:
                    meter.style.backgroundColor = '#f39c12';
                    meter.style.width = '50%';
                    break;
                case 3:
                    meter.style.backgroundColor = '#3498db';
                    meter.style.width = '75%';
                    break;
                case 4:
                case 5:
                    meter.style.backgroundColor = '#2ecc71';
                    meter.style.width = '100%';
                    break;
            }
        }
        
        // Form validation
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const nama = document.getElementById('nama').value.trim();
            
            // Reset error states
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            let isValid = true;
            
            // Validate username
            if (username === '') {
                document.getElementById('username').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate password if provided
            if (password !== '' && password.length < 6) {
                document.getElementById('password').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate name
            if (nama === '') {
                document.getElementById('nama').classList.add('is-invalid');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap periksa kembali data yang diisi!');
            }
        });
        
        // Real-time validation
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.id === 'password' && this.value === '') {
                    // Password is optional for edit, only validate if not empty
                    return;
                }
                
                if (this.value.trim() === '') {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            input.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    this.classList.remove('is-invalid');
                }
                
                // Check password strength if password field
                if (this.id === 'password') {
                    checkPasswordStrength(this.value);
                }
            });
        });
        
        // Initialize password strength check if password has value
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.value) {
                checkPasswordStrength(passwordInput.value);
            }
        });
    </script>
</body>
</html>