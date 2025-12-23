<?php
// view/sidebar.php

// Fungsi untuk membuat URL yang benar
function getUrl($path) {
    // Cek apakah kita di root atau di subfolder
    $current_dir = dirname($_SERVER['PHP_SELF']);
    
    // Jika di root folder
    if ($current_dir == '/' || $current_dir == '\\' || $current_dir == '/sistem_pengingat_obat') {
        return $path;
    } 
    // Jika di subfolder (admin, pasien, dll)
    else {
        return '../' . $path;
    }
}

// Debug info (hapus setelah testing)
// echo "<!-- Current dir: " . dirname($_SERVER['PHP_SELF']) . " -->";
?>

<nav class="sidebar">
    <div style="padding: 0 25px 20px 25px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
        <h3 style="font-size: 1.2rem; color: #3498db; font-weight: 600;">
            <i class="fas fa-bars"></i> MENU UTAMA
        </h3>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?php echo getUrl('index.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?php echo getUrl('admin/index.php'); ?>" class="<?php echo strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-shield"></i>
                <span>Manajemen Admin</span>
            </a>
        </li>
        <li>
            <a href="<?php echo getUrl('pasien/index.php'); ?>" class="<?php echo strpos($_SERVER['PHP_SELF'], '/pasien/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-injured"></i>
                <span>Data Pasien</span>
            </a>
        </li>
        <li>
            <a href="<?php echo getUrl('obat/index.php'); ?>" class="<?php echo strpos($_SERVER['PHP_SELF'], '/obat/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-pills"></i>
                <span>Data Obat</span>
            </a>
        </li>
        <li>
            <a href="<?php echo getUrl('jadwal/index.php'); ?>" class="<?php echo strpos($_SERVER['PHP_SELF'], '/jadwal/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal Minum</span>
            </a>
        </li>
            <a href="<?php echo getUrl('auth/logout.php'); ?>">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</nav>