-- Perubahan ini menambahkan kolom untuk menyimpan nama file scan raport.
-- Jalankan perintah SQL ini di phpMyAdmin pada database 'ppdbonline'.

ALTER TABLE `nilai_raport`
ADD `file_raport` VARCHAR(255) NULL DEFAULT NULL AFTER `rata_rata`;
