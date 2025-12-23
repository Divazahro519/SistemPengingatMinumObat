<style>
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
</style>

  <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-info">
                <div class="footer-left">
                    <div class="footer-title">Universitas Pelita Bangsa</div>
                    <div class="footer-subtitle">Program Studi Teknik Informatika - Fakultas Teknik</div>
                </div>
                <div class="footer-right">
                    <div class="footer-title">Sistem Pengingat Minum Obat</div>
                    <div class="footer-subtitle">Manajemen Admin - Dashboard Administrator</div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 Sistem Pengingat Minum Obat. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        function confirmDelete(message) {
            return confirm(message + "\nTindakan ini tidak dapat dibatalkan.");
        }
    
    // Konfirmasi hapus data
    function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
        return confirm(message + "\nTindakan ini tidak dapat dibatalkan.");
    }
</script>
</body>
</html>