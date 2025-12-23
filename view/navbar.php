<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-pills"></i> Sistem Pengingat Obat
        </a>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['nama'] ?? 'User'); ?>
            </span>
            <a href="../auth/logout.php" class="btn btn-sm btn-outline-light">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>