<?php include 'templates/header.php'; ?>
<?php require '../config/database.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<?php
// Ambil statistik
$total_pendaftar = $pdo->query('SELECT count(*) FROM siswa')->fetchColumn();
$total_diterima = $pdo->query("SELECT count(*) FROM siswa WHERE status_pendaftaran = 'diterima'")->fetchColumn();
$total_ditolak = $pdo->query("SELECT count(*) FROM siswa WHERE status_pendaftaran = 'ditolak'")->fetchColumn();
$total_pending = $pdo->query("SELECT count(*) FROM siswa WHERE status_pendaftaran = 'pending'")->fetchColumn();
?>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Pendaftar</h5>
                <p class="card-text fs-4"><?php echo $total_pendaftar; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Diterima</h5>
                <p class="card-text fs-4"><?php echo $total_diterima; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Ditolak</h5>
                <p class="card-text fs-4"><?php echo $total_ditolak; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending</h5>
                <p class="card-text fs-4"><?php echo $total_pending; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        Pendaftar Terbaru
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>Jalur</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM siswa ORDER BY tanggal_daftar DESC LIMIT 5");
                $i = 1;
                while ($row = $stmt->fetch()) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['nomor_pendaftaran']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jalur_pendaftaran']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status_pendaftaran']) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
