-- Membuat Database
CREATE DATABASE IF NOT EXISTS ppdbonline;
USE ppdbonline;

-- Tabel untuk Siswa Calon Peserta Didik
CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_pendaftaran` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') NOT NULL,
  `nama_orangtua` varchar(100) NOT NULL,
  `telepon_orangtua` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jalur_pendaftaran` enum('prestasi_akademik','prestasi_non_akademik','afirmasi') NOT NULL,
  `status_pendaftaran` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `tanggal_daftar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `nomor_pendaftaran` (`nomor_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Nilai Raport (Jalur Prestasi Akademik)
CREATE TABLE `nilai_raport` (
  `id_nilai` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `semester` int(1) NOT NULL,
  `matematika` decimal(5,2) NOT NULL,
  `bahasa_indonesia` decimal(5,2) NOT NULL,
  `bahasa_inggris` decimal(5,2) NOT NULL,
  `ipa` decimal(5,2) NOT NULL,
  `ips` decimal(5,2) NOT NULL,
  `pkn` decimal(5,2) NOT NULL,
  `rata_rata` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_nilai`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `nilai_raport_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Prestasi Non-Akademik
CREATE TABLE `prestasi_non_akademik` (
  `id_prestasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `jenis_lomba` varchar(100) NOT NULL,
  `tingkat` enum('sekolah','kecamatan','kabupaten','provinsi','nasional') NOT NULL,
  `juara` int(2) NOT NULL,
  `tahun` year(4) NOT NULL,
  `sertifikat` varchar(255) NOT NULL,
  PRIMARY KEY (`id_prestasi`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `prestasi_non_akademik_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Dokumen Afirmasi (KIP/SKTM)
CREATE TABLE `dokumen_afirmasi` (
  `id_dokumen` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `jenis_dokumen` enum('KIP','SKTM') NOT NULL,
  `nomor_dokumen` varchar(100) NOT NULL,
  `file_dokumen` varchar(255) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  PRIMARY KEY (`id_dokumen`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `dokumen_afirmasi_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Admin
CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level` enum('superadmin','admin') NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menambahkan admin default
INSERT INTO `admin` (`username`, `password`, `nama_lengkap`, `level`) VALUES
('admin', '$2y$10$I.Zc8xL3uB7PzR5fJ3E5X.kL3jF5sN1eR2tT7uV6wX9yO8zZ0a', 'Administrator', 'superadmin'); -- password: admin

-- Tabel untuk Pengumuman
CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `tanggal_pengumuman` datetime NOT NULL,
  `status_kelulusan` enum('diterima','ditolak') NOT NULL,
  `catatan` text,
  PRIMARY KEY (`id_pengumuman`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
