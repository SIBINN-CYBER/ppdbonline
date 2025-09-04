<?php $body_class = 'home-background'; include 'templates/header.php'; ?>

<div class="p-4 p-md-5 rounded-3 shadow-sm content-panel-more-blur">
    <h3 class="text-center mb-4">Formulir Pendaftaran Siswa Baru</h3>
        <form action="proses_pendaftaran.php" method="POST">
            
            <!-- Data Diri -->
            <h5>Data Pribadi</h5>
            <hr>
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="agama" class="form-label">Agama</label>
                    <select class="form-select" id="agama" name="agama" required>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                </div>
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
            </div>

            <!-- Data Orang Tua -->
            <h5 class="mt-4">Data Orang Tua/Wali</h5>
            <hr>
            <div class="mb-3">
                <label for="nama_orangtua" class="form-label">Nama Orang Tua/Wali</label>
                <input type="text" class="form-control" id="nama_orangtua" name="nama_orangtua" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="telepon_orangtua" class="form-label">No. Telepon/HP</label>
                    <input type="tel" class="form-control" id="telepon_orangtua" name="telepon_orangtua" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>

            <!-- Jalur Pendaftaran -->
            <h5 class="mt-4">Jalur Pendaftaran</h5>
            <hr>
            <div class="mb-3">
                <label for="jalur_pendaftaran" class="form-label">Pilih Jalur Pendaftaran</label>
                <select class="form-select" id="jalur_pendaftaran" name="jalur_pendaftaran" required onchange="toggleJalur()">
                    <option selected disabled value="">-- Pilih Jalur --</option>
                    <option value="prestasi_akademik">Prestasi Akademik</option>
                    <option value="prestasi_non_akademik">Prestasi Non-Akademik</option>
                    <option value="afirmasi">Afirmasi</option>
                </select>
            </div>

            <!-- Form Dinamis: Prestasi Akademik -->
            <div id="form_akademik" class="d-none">
                <h6>Input Nilai Raport (Semester 1-5)</h6>
                <p class="form-text" style="color: white !important;">Silakan isi nilai sesuai dengan yang tertera pada raport Anda.</p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Semester</th>
                                <th>Matematika</th>
                                <th>B. Indonesia</th>
                                <th>B. Inggris</th>
                                <th>IPA</th>
                                <th>IPS</th>
                                <th>PKn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <tr>
                                <td><strong>Sem <?php echo $i; ?></strong></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][matematika]"></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][bahasa_indonesia]"></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][bahasa_inggris]"></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][ipa]"></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][ips]"></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai[<?php echo $i; ?>][pkn]"></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Dinamis: Prestasi Non-Akademik -->
            <div id="form_non_akademik" class="d-none">
                <h6>Input Prestasi Non-Akademik</h6>
                <div class="mb-3">
                    <label for="jenis_lomba" class="form-label">Nama Kejuaraan/Lomba</label>
                    <input type="text" class="form-control" id="jenis_lomba" name="jenis_lomba">
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="tingkat" class="form-label">Tingkat</label>
                        <select class="form-select" name="tingkat">
                            <option value="sekolah">Sekolah</option>
                            <option value="kecamatan">Kecamatan</option>
                            <option value="kabupaten">Kabupaten</option>
                            <option value="provinsi">Provinsi</option>
                            <option value="nasional">Nasional</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="juara" class="form-label">Juara Ke</label>
                        <input type="number" class="form-control" name="juara">
                    </div>
                    <div class="col-md-4">
                        <label for="tahun" class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="tahun" placeholder="Contoh: 2024">
                    </div>
                </div>
                 <div class="mb-3 mt-3">
                    <label for="sertifikat_nomor" class="form-label">Nomor Sertifikat (Jika Ada)</label>
                    <input type="text" class="form-control" id="sertifikat_nomor" name="sertifikat">
                </div>
            </div>

            <!-- Form Dinamis: Afirmasi -->
            <div id="form_afirmasi" class="d-none">
                <h6>Input Dokumen Afirmasi</h6>
                <div class="mb-3">
                    <label for="jenis_dokumen" class="form-label">Jenis Dokumen</label>
                    <select class="form-select" id="jenis_dokumen" name="jenis_dokumen">
                        <option value="KIP">Kartu Indonesia Pintar (KIP)</option>
                        <option value="SKTM">Surat Keterangan Tidak Mampu (SKTM)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nomor_dokumen" class="form-label">Nomor Dokumen</label>
                    <input type="text" class="form-control" id="nomor_dokumen" name="nomor_dokumen">
                </div>
                <div class="mb-3">
                    <label for="tanggal_terbit" class="form-label">Tanggal Terbit Dokumen</label>
                    <input type="date" class="form-control" id="tanggal_terbit" name="tanggal_terbit">
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>
</div>

<script>
function toggleJalur() {
    // Sembunyikan semua form dinamis terlebih dahulu
    document.getElementById('form_akademik').classList.add('d-none');
    document.getElementById('form_non_akademik').classList.add('d-none');
    document.getElementById('form_afirmasi').classList.add('d-none');

    // Ambil nilai dari dropdown
    const selectedJalur = document.getElementById('jalur_pendaftaran').value;

    // Tampilkan form yang sesuai
    if (selectedJalur === 'prestasi_akademik') {
        document.getElementById('form_akademik').classList.remove('d-none');
    } else if (selectedJalur === 'prestasi_non_akademik') {
        document.getElementById('form_non_akademik').classList.remove('d-none');
    } else if (selectedJalur === 'afirmasi') {
        document.getElementById('form_afirmasi').classList.remove('d-none');
    }
}
</script>

<?php include 'templates/footer.php'; ?>
