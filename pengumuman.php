<?php 
require 'config/database.php';
$hasil = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor_pendaftaran = $_POST['nomor_pendaftaran'];
    if (!empty($nomor_pendaftaran)) {
        $sql = "SELECT nama_lengkap, status_pendaftaran FROM siswa WHERE nomor_pendaftaran = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nomor_pendaftaran]);
        $hasil = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
$body_class = 'home-background';
include 'templates/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-5 my-auto">
        <div class="p-4 rounded-3 shadow-sm content-panel-soft text-center">
            <h3 class="text-center mb-4">Cek Pengumuman Kelulusan</h3>
            <p>Masukkan nomor pendaftaran Anda untuk melihat hasil seleksi.</p>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nomor_pendaftaran" class="form-label">Nomor Pendaftaran</label>
                    <input type="text" class="form-control" id="nomor_pendaftaran" name="nomor_pendaftaran" required>
                </div>
                <button type="submit" class="btn btn-primary">Cek Status</button>
            </form>
        </div>

        <?php if ($hasil): ?>
            <div class="p-4 rounded-3 shadow-sm mt-4 content-panel-soft text-center">
                <h4 class="text-center mb-4">Hasil Pencarian</h4>
                <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($hasil['nama_lengkap']); ?></p>
                <p><strong>Status:</strong> 
                    <?php 
                        $status = $hasil['status_pendaftaran'];
                        $badge_class = 'bg-secondary';
                        if ($status == 'diterima') {
                            $badge_class = 'bg-success';
                        } elseif ($status == 'ditolak') {
                            $badge_class = 'bg-danger';
                        }
                        echo "<span class='badge {$badge_class} fs-6'>" . ucfirst($status) . "</span>";
                    ?>
                </p>
                <hr>
                <div class="text-center">
                    <a href="cetak_hasil.php?nomor=<?php echo htmlspecialchars($_POST['nomor_pendaftaran']); ?>" target="_blank" class="btn btn-info"><i class="bi bi-printer-fill"></i> Cetak Bukti Kelulusan</a>
                </div>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <div class="alert alert-warning mt-4" role="alert">
                Nomor pendaftaran tidak ditemukan.
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'templates/footer.php'; ?>