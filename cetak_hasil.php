<?php
require 'config/database.php';

if (!isset($_GET['nomor']) || empty($_GET['nomor'])) {
    die("Nomor pendaftaran tidak valid.");
}

$nomor_pendaftaran = $_GET['nomor'];

$sql = "SELECT * FROM siswa WHERE nomor_pendaftaran = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nomor_pendaftaran]);
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Kelulusan - <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
        body {
            font-family: 'Times New Roman', Times, serif;
        }
        .container-print {
            max-width: 800px;
            border: 2px solid #000;
            padding: 2rem;
            margin: 2rem auto;
        }
        .school-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .school-header img {
            width: 80px;
        }
        .content-table th, .content-table td {
            padding: 0.5rem;
        }
        .status-box {
            border: 1px solid #ccc;
            padding: 1rem;
            margin-top: 2rem;
            text-align: center;
        }
        .status-diterima {
            color: green !important;
            font-weight: bold;
        }
        .status-ditolak {
            color: red !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="text-center mt-3 no-print">
        <button onclick="window.print();" class="btn btn-primary">Cetak Ulang</button>
        <a href="pengumuman.php" class="btn btn-secondary">Kembali</a>
    </div>
    <div class="container-print">
        <div class="school-header">
            <img src="assets/img/logo.png" alt="Logo Sekolah">
            <h4>PEMERINTAH KABUPATEN BANJARNEGARA</h4>
            <h4>DINAS PENDIDIKAN, KEPEMUDAAN DAN OLAHRAGA</h4>
            <h3>SMP NEGERI 1 BANJARNEGARA</h3>
            <small>Jl. Jenderal Sudirman No. 1, Banjarnegara, Telp. (0286) 591234</small>
        </div>

        <h4 class="text-center">SURAT KETERANGAN HASIL SELEKSI</h4>
        <p class="text-center">PENERIMAAN PESERTA DIDIK BARU (PPDB) TAHUN AJARAN 2025/2026</p>
        
        <p>Berdasarkan hasil seleksi Penerimaan Peserta Didik Baru (PPDB) SMP Negeri 1 Banjarnegara, dengan ini menerangkan bahwa:</p>

        <table class="table table-bordered content-table">
            <tr>
                <th style="width: 30%;">Nomor Pendaftaran</th>
                <td><?php echo htmlspecialchars($siswa['nomor_pendaftaran']); ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
            </tr>
            <tr>
                <th>Asal Sekolah</th>
                <td><?php echo htmlspecialchars($siswa['asal_sekolah']); ?></td>
            </tr>
        </table>

        <p>Dinyatakan:</p>
        <div class="status-box">
            <?php if ($siswa['status_pendaftaran'] == 'diterima'): ?>
                <h2 class="status-diterima">DITERIMA</h2>
                <p>Sebagai calon peserta didik baru SMP Negeri 1 Banjarnegara Tahun Ajaran 2025/2026.</p>
            <?php else: ?>
                <h2 class="status-ditolak">TIDAK DITERIMA</h2>
                <p>Jangan berkecil hati dan tetap semangat.</p>
            <?php endif; ?>
        </div>

        <div class="row mt-5">
            <div class="col-4 offset-8 text-center">
                <p>Banjarnegara, <?php echo date('d F Y'); ?></p>
                <p>Kepala SMP Negeri 1 Banjarnegara</p>
                <br><br><br>
                <p><strong>(Nama Kepala Sekolah)</strong></p>
                <p>NIP: (NIP Kepala Sekolah)</p>
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
