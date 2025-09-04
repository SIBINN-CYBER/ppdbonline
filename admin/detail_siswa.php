<?php 
include 'templates/header.php'; 
require '../config/database.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Siswa tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit;
}

$id_siswa = $_GET['id'];

// Ambil data utama siswa
$stmt_siswa = $pdo->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$stmt_siswa->execute([$id_siswa]);
$siswa = $stmt_siswa->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    echo "<div class='alert alert-danger'>Data siswa tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit;
}

// Ambil data spesifik jalur
$detail_jalur = null;
if ($siswa['jalur_pendaftaran'] == 'prestasi_non_akademik') {
    $stmt_detail = $pdo->prepare("SELECT * FROM prestasi_non_akademik WHERE id_siswa = ?");
    $stmt_detail->execute([$id_siswa]);
    $detail_jalur = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);
} elseif ($siswa['jalur_pendaftaran'] == 'afirmasi') {
    $stmt_detail = $pdo->prepare("SELECT * FROM dokumen_afirmasi WHERE id_siswa = ?");
    $stmt_detail->execute([$id_siswa]);
    $detail_jalur = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);
} // Tambahkan untuk nilai raport jika perlu

?>

<h1 class="h2">Detail Pendaftar</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></h5>
        <span>No. Daftar: <?php echo htmlspecialchars($siswa['nomor_pendaftaran']); ?></span>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Data Pribadi</h6>
                <table class="table table-sm table-bordered">
                    <tr><th>Jenis Kelamin</th><td><?php echo $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td></tr>
                    <tr><th>TTL</th><td><?php echo htmlspecialchars($siswa['tempat_lahir']) . ', ' . date('d-m-Y', strtotime($siswa['tanggal_lahir'])); ?></td></tr>
                    <tr><th>Alamat</th><td><?php echo htmlspecialchars($siswa['alamat_lengkap']); ?></td></tr>
                    <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($siswa['asal_sekolah']); ?></td></tr>
                    <tr><th>Agama</th><td><?php echo htmlspecialchars($siswa['agama']); ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Data Orang Tua & Kontak</h6>
                <table class="table table-sm table-bordered">
                    <tr><th>Nama Ortu/Wali</th><td><?php echo htmlspecialchars($siswa['nama_orangtua']); ?></td></tr>
                    <tr><th>Telepon</th><td><?php echo htmlspecialchars($siswa['telepon_orangtua']); ?></td></tr>
                    <tr><th>Email</th><td><?php echo htmlspecialchars($siswa['email']); ?></td></tr>
                </table>
            </div>
        </div>
        
        <hr>

        <h6>Detail Jalur Pendaftaran: <?php echo ucfirst(str_replace('_', ' ', $siswa['jalur_pendaftaran'])); ?></h6>
        <?php if ($detail_jalur): ?>
            <?php if ($siswa['jalur_pendaftaran'] == 'prestasi_non_akademik'): ?>
                <table class="table table-sm table-bordered">
                    <thead><tr><th>Jenis Lomba</th><th>Sertifikat</th></tr></thead>
                    <tbody>
                        <?php foreach($detail_jalur as $prestasi): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prestasi['jenis_lomba']); ?></td>
                            <td><a href="../uploads/<?php echo htmlspecialchars($prestasi['sertifikat']); ?>" target="_blank">Lihat File</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($siswa['jalur_pendaftaran'] == 'afirmasi'): ?>
                 <table class="table table-sm table-bordered">
                    <thead><tr><th>Jenis Dokumen</th><th>File</th></tr></thead>
                    <tbody>
                        <?php foreach($detail_jalur as $dokumen): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dokumen['jenis_dokumen']); ?></td>
                            <td><a href="../uploads/<?php echo htmlspecialchars($dokumen['file_dokumen']); ?>" target="_blank">Lihat File</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php else: ?>
            <p>Tidak ada data detail untuk jalur ini.</p>
        <?php endif; ?>

        <a href="pendaftar.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
