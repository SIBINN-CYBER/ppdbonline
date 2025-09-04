<?php
require '../config/database.php';
session_start();

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id_siswa = $_GET['id'];
    $status = $_GET['status'];

    // Validasi status
    if (in_array($status, ['diterima', 'ditolak', 'pending'])) {
        try {
            $sql = "UPDATE siswa SET status_pendaftaran = ? WHERE id_siswa = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status, $id_siswa]);

            // Redirect kembali ke halaman pendaftar
            header("Location: pendaftar.php");
            exit();

        } catch (PDOException $e) {
            die("Gagal mengupdate status: " . $e->getMessage());
        }
    } else {
        die("Status tidak valid.");
    }
} else {
    header("Location: pendaftar.php");
    exit();
}
?>
