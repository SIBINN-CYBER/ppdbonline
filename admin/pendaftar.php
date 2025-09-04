<?php 
include 'templates/header.php'; 
require '../config/database.php';

// Logika Filter dan Pencarian
$where_clauses = [];
$params = [];

if (!empty($_GET['status'])) {
    $where_clauses[] = 'status_pendaftaran = ?';
    $params[] = $_GET['status'];
}
if (!empty($_GET['jalur'])) {
    $where_clauses[] = 'jalur_pendaftaran = ?';
    $params[] = $_GET['jalur'];
}
if (!empty($_GET['search'])) {
    $where_clauses[] = '(nama_lengkap LIKE ? OR nomor_pendaftaran LIKE ?)';
    $search_param = "%{$_GET['search']}%";
    $params[] = $search_param;
    $params[] = $search_param;
}

$sql = "SELECT * FROM siswa";
if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}
$sql .= " ORDER BY tanggal_daftar DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pendaftar = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h1 class="h2">Manajemen Pendaftar</h1>

<div class="card">
    <div class="card-header">
        Filter & Pencarian
    </div>
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari Nama/No. Daftar..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <select name="jalur" class="form-select">
                    <option value="">Semua Jalur</option>
                    <option value="prestasi_akademik" <?php echo ($_GET['jalur'] ?? '') == 'prestasi_akademik' ? 'selected' : ''; ?>>Prestasi Akademik</option>
                    <option value="prestasi_non_akademik" <?php echo ($_GET['jalur'] ?? '') == 'prestasi_non_akademik' ? 'selected' : ''; ?>>Prestasi Non-Akademik</option>
                    <option value="afirmasi" <?php echo ($_GET['jalur'] ?? '') == 'afirmasi' ? 'selected' : ''; ?>>Afirmasi</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="diterima" <?php echo ($_GET['status'] ?? '') == 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                    <option value="ditolak" <?php echo ($_GET['status'] ?? '') == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="pendaftar.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive mt-4">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>No. Pendaftaran</th>
                <th>Nama Lengkap</th>
                <th>Jalur</th>
                <th>Tgl. Daftar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pendaftar)): ?>
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            <?php else: ?>
                <?php $i = 1; foreach ($pendaftar as $siswa): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($siswa['nomor_pendaftaran']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['jalur_pendaftaran']); ?></td>
                        <td><?php echo date('d-m-Y H:i', strtotime($siswa['tanggal_daftar'])); ?></td>
                        <td><?php echo htmlspecialchars($siswa['status_pendaftaran']); ?></td>
                        <td>
                            <a href="detail_siswa.php?id=<?php echo $siswa['id_siswa']; ?>" class="btn btn-sm btn-info">Detail</a>
                            <a href="update_status.php?id=<?php echo $siswa['id_siswa']; ?>&status=diterima" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin menerima siswa ini?')">Terima</a>
                            <a href="update_status.php?id=<?php echo $siswa['id_siswa']; ?>&status=ditolak" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menolak siswa ini?')">Tolak</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>
