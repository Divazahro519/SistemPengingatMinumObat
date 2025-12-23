<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-pills"></i>
                <div>
                    <h1>Sistem Pengingat Minum Obat</h1>
                    <span>Universitas Pelita Bangsa</span>
                </div>
            </div>
            <div class="user-info">
                <?php if(isset($_SESSION['username'])): ?>
                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<?php if(isset($_SESSION['success'])): ?>
<div class="container">
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> 
        <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
        ?>
    </div>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="container">
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> 
        <?php 
            echo $_SESSION['error']; 
            unset($_SESSION['error']);
        ?>
    </div>
</div>
<?php endif; ?>