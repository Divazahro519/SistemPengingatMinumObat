<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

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
        $query = "INSERT INTO jadwal_minum (id_pasien, id_obat, waktu_minum, dosis, catatan) 
                  VALUES ('$pasien_id', '$obat_id', '$waktu', '$dosis', '$catatan')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: index.php?success=Jadwal berhasil ditambahkan");
            exit();
        } else {
            $error = "Gagal menambahkan jadwal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Minum Obat - Sistem Pengingat Minum Obat</title>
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
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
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
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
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
            background: linear-gradient(135deg, var(--success) 0%, #219653 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.3);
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
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
        }
        
        /* Alert Styles */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid transparent;
        }
        
        .alert-danger {
            background-color: #fde8e8;
            border-color: var(--danger);
            color: #c53030;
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
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 15px;
            }
            
            .content-header {
                padding: 20px;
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
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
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
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <h1><i class="fas fa-calendar-plus"></i> Tambah Jadwal Minum Obat</h1>
                <div class="breadcrumb">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">/</span>
                    <a href="index.php">Jadwal Minum</a>
                    <span class="separator">/</span>
                    <span>Tambah Jadwal</span>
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
            <h1><i class="fas fa-calendar-plus"></i> Tambah Jadwal Minum Obat Baru</h1>
            <p>Isi form di bawah untuk menambahkan jadwal minum obat baru</p>
        </div>
        
        <!-- Form Container -->
        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-card">
                <div class="form-header">
                    <h2><i class="fas fa-info-circle"></i> Informasi Jadwal Minum Obat</h2>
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
                                                <?php echo (isset($_POST['pasien_id']) && $_POST['pasien_id'] == $patient['id_pasien']) ? 'selected' : ''; ?>>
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
                                                <?php echo (isset($_POST['obat_id']) && $_POST['obat_id'] == $medicine['id_obat']) ? 'selected' : ''; ?>>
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
                                    <input type="datetime-local" class="form-control" id="waktu" name="waktu" 
                                           value="<?php echo isset($_POST['waktu']) ? $_POST['waktu'] : ''; ?>" 
                                           required>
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
                                    <input type="text" class="form-control" id="dosis" name="dosis" 
                                           value="<?php echo isset($_POST['dosis']) ? htmlspecialchars($_POST['dosis']) : ''; ?>" 
                                           placeholder="Contoh: 1 tablet, 10 ml, 2 kapsul" required>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Tentukan jumlah/dosis obat yang harus diminum
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="catatan" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="catatan" name="catatan" 
                                              placeholder="Tambahkan catatan atau instruksi khusus..." 
                                              rows="5"><?php echo isset($_POST['catatan']) ? htmlspecialchars($_POST['catatan']) : ''; ?></textarea>
                                    <div class="form-help">
                                        <i class="fas fa-info-circle"></i> Catatan tambahan untuk pasien atau pengasuh
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Jadwal
                            </button>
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
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Set waktu default ke hari ini jam berikutnya
        function setDefaultTime() {
            const now = new Date();
            now.setMinutes(now.getMinutes() + 60); // Tambah 1 jam dari sekarang
            now.setMinutes(0, 0, 0); // Set ke jam tepat
            
            // Format ke YYYY-MM-DDThh:mm
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            
            const defaultTime = `${year}-${month}-${day}T${hours}:${minutes}`;
            
            // Set nilai input waktu jika belum diisi
            const waktuInput = document.getElementById('waktu');
            if (waktuInput && !waktuInput.value) {
                waktuInput.value = defaultTime;
            }
        }
        
        // Auto-fill dosis berdasarkan obat yang dipilih
        document.getElementById('obat_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.text.includes('-')) {
                const dosisFromOption = selectedOption.text.split('-')[1].trim();
                const dosisInput = document.getElementById('dosis');
                if (!dosisInput.value) {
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
        
        // Set waktu default saat halaman dimuat
        document.addEventListener('DOMContentLoaded', setDefaultTime);
    </script>
</body>
</html>