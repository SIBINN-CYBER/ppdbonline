<?php
require 'config/database.php';

// Fungsi untuk membuat nomor pendaftaran unik
function generateNomorPendaftaran($pdo) {
    $query = "SELECT COUNT(*) as total FROM siswa WHERE DATE(tanggal_daftar) = CURDATE()";
    $stmt = $pdo->query($query);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $urutan = $row['total'] + 1;
    $nomor = 'PPDB' . date('Ymd') . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    return $nomor;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nomor_pendaftaran = generateNomorPendaftaran($pdo);

    try {
        $pdo->beginTransaction();

        // 1. Insert ke tabel siswa
        $sql_siswa = "INSERT INTO siswa (nomor_pendaftaran, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat_lengkap, asal_sekolah, agama, nama_orangtua, telepon_orangtua, email, jalur_pendaftaran) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_siswa = $pdo->prepare($sql_siswa);
        $stmt_siswa->execute([
            $nomor_pendaftaran, 
            $_POST['nama_lengkap'], 
            $_POST['jenis_kelamin'], 
            $_POST['tempat_lahir'], 
            $_POST['tanggal_lahir'], 
            $_POST['alamat_lengkap'], 
            $_POST['asal_sekolah'], 
            $_POST['agama'], 
            $_POST['nama_orangtua'], 
            $_POST['telepon_orangtua'], 
            $_POST['email'], 
            $_POST['jalur_pendaftaran']
        ]);
        $id_siswa = $pdo->lastInsertId();

        // 2. Insert ke tabel spesifik berdasarkan jalur
        $jalur = $_POST['jalur_pendaftaran'];

        if ($jalur == 'prestasi_akademik') {
            $nilai_mapel = $_POST['nilai'] ?? [];
            if (empty($nilai_mapel)) {
                throw new Exception("Data nilai tidak boleh kosong.");
            }

            $sql_raport = "INSERT INTO nilai_raport (id_siswa, semester, matematika, bahasa_indonesia, bahasa_inggris, ipa, ips, pkn, rata_rata) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_raport = $pdo->prepare($sql_raport);

            for ($i = 1; $i <= 5; $i++) {
                $semester_nilai = $nilai_mapel[$i] ?? [];
                $mat = (float)($semester_nilai['matematika'] ?? 0);
                $ind = (float)($semester_nilai['bahasa_indonesia'] ?? 0);
                $ing = (float)($semester_nilai['bahasa_inggris'] ?? 0);
                $ipa = (float)($semester_nilai['ipa'] ?? 0);
                $ips = (float)($semester_nilai['ips'] ?? 0);
                $pkn = (float)($semester_nilai['pkn'] ?? 0);

                $subjects = [$mat, $ind, $ing, $ipa, $ips, $pkn];
                $total_nilai = array_sum($subjects);
                $jumlah_mapel = count($subjects);
                $rata_rata = $jumlah_mapel > 0 ? $total_nilai / $jumlah_mapel : 0;

                $stmt_raport->execute([$id_siswa, $i, $mat, $ind, $ing, $ipa, $ips, $pkn, $rata_rata]);
            }

        } elseif ($jalur == 'prestasi_non_akademik') {
            $sql_prestasi = "INSERT INTO prestasi_non_akademik (id_siswa, jenis_lomba, tingkat, juara, tahun, sertifikat) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_prestasi = $pdo->prepare($sql_prestasi);
            $stmt_prestasi->execute([
                $id_siswa, 
                $_POST['jenis_lomba'], 
                $_POST['tingkat'], 
                $_POST['juara'], 
                $_POST['tahun'], 
                $_POST['sertifikat']
            ]);

        } elseif ($jalur == 'afirmasi') {
            $sql_afirmasi = "INSERT INTO dokumen_afirmasi (id_siswa, jenis_dokumen, nomor_dokumen, tanggal_terbit) VALUES (?, ?, ?, ?)";
            $stmt_afirmasi = $pdo->prepare($sql_afirmasi);
            $stmt_afirmasi->execute([
                $id_siswa, 
                $_POST['jenis_dokumen'], 
                $_POST['nomor_dokumen'], 
                $_POST['tanggal_terbit']
            ]);
        }

        $pdo->commit();

        // Redirect ke halaman sukses
        header("Location: pendaftaran_sukses.php?nomor=" . $nomor_pendaftaran);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Pendaftaran gagal: " . $e->getMessage());
    }
}
?>
