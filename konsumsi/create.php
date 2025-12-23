<?php
require_once '../config/session.php';
require_once '../config/database.php';
Session::checkAuth();

$database = new Database();
$db = $database->getConnection();

// Get schedules for dropdown
if ($_SESSION['role'] == 'admin') {
    $query = "SELECT j.*, p.nama as nama_pasien, o.nama as nama_obat 
              FROM jadwal j
              JOIN pasien p ON j.pasien_id = p.id
              JOIN obat o ON j.obat_id = o.id
              WHERE j.id NOT IN (SELECT jadwal_id FROM konsumsi WHERE DATE(waktu_konsumsi) = CURDATE())
              ORDER BY j.waktu";
    $stmt = $db->prepare($query);
} else {
    $query = "SELECT j.*, p.nama as nama_pasien, o.nama as nama_obat 
              FROM jadwal j
              JOIN pasien p ON j.pasien_id = p.id
              JOIN obat o ON j.obat_id = o.id
              WHERE p.user_id = :user_id
              AND j.id NOT IN (SELECT jadwal_id FROM konsumsi WHERE DATE(waktu_konsumsi) = CURDATE())
              ORDER BY j.waktu";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
}
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jadwal_id = $_POST['jadwal_id'];
    $waktu_konsumsi = $_POST['waktu_konsumsi'];
    
    $query = "INSERT INTO konsumsi (jadwal_id, waktu_konsumsi) VALUES (:jadwal_id, :waktu_konsumsi)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':jadwal_id', $jadwal_id);
    $stmt->bindParam(':waktu_konsumsi', $waktu_konsumsi);
    
    if ($stmt->execute()) {
        header("Location: index.php?success=Konsumsi obat berhasil dicatat");
        exit();
    } else {
        $error = "Gagal mencatat konsumsi obat!";
    }
}
?>

<?php include '../view/header.php'; ?>
<?php include '../view/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../view/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Catat Konsumsi Obat</h1>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="jadwal_id" class="form-label">Pilih Jadwal</label>
                            <select class="form-control" id="jadwal_id" name="jadwal_id" required>
                                <option value="">Pilih Jadwal</option>
                                <?php foreach ($schedules as $schedule): ?>
                                    <option value="<?php echo $schedule['id']; ?>">
                                        <?php echo htmlspecialchars($schedule['nama_pasien']); ?> - 
                                        <?php echo htmlspecialchars($schedule['nama_obat']); ?> - 
                                        <?php echo date('d/m/Y H:i', strtotime($schedule['waktu'])); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_konsumsi" class="form-label">Waktu Konsumsi</label>
                            <input type="datetime-local" class="form-control" id="waktu_konsumsi" name="waktu_konsumsi" 
                                   value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Catat Konsumsi</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../view/footer.php'; ?>