<?php include 'templates/header.php'; ?>

<div class="container text-center">
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading">Pendaftaran Berhasil!</h4>
        <p>Terima kasih telah melakukan pendaftaran. Data Anda telah kami simpan.</p>
        <hr>
        <p class="mb-0">Silakan simpan dan catat Nomor Pendaftaran Anda di bawah ini untuk digunakan saat pengecekan pengumuman kelulusan.</p>
    </div>

    <div class="card mx-auto shadow-sm" style="width: 25rem;">
        <div class="card-body">
            <h5 class="card-title">Nomor Pendaftaran Anda</h5>
            <p class="card-text fs-3 fw-bold bg-light p-3 rounded">
                <?php echo htmlspecialchars($_GET['nomor']); ?>
            </p>
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
