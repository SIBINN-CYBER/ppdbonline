<?php 
$body_class = 'home-background';
include 'templates/header.php'; 
?>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="p-4 rounded-3 shadow-sm content-panel-more-blur">
            <h3 class="mb-4">Hubungi Kami</h3>
            <p>Jika Anda memiliki pertanyaan atau membutuhkan bantuan terkait proses PPDB Online, silakan hubungi kami melalui kontak di bawah ini.</p>
            
            <h5>Panitia PPDB SMP NEGERI 1 BANJARNEGARA</h5>
            <ul class="list-unstyled">
                <li><strong>Telepon:</strong> (0286) 591234</li>
                <li><strong>Email:</strong> <a href="mailto:info@smpn1banjarnegara.sch.id">info@smpn1banjarnegara.sch.id</a></li>
                <li><strong>Alamat:</strong> Jl. Jenderal Sudirman No. 1, Banjarnegara, Jawa Tengah</li>
            </ul>

            <hr>

            <h5>Formulir Kontak</h5>
            <form>
                <div class="mb-3">
                    <label for="nama_kontak" class="form-label">Nama Anda</label>
                    <input type="text" class="form-control" id="nama_kontak">
                </div>
                <div class="mb-3">
                    <label for="email_kontak" class="form-label">Email Anda</label>
                    <input type="email" class="form-control" id="email_kontak">
                </div>
                <div class="mb-3">
                    <label for="pesan_kontak" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan_kontak" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="p-4 rounded-3 shadow-sm content-panel-more-blur">
            <h4 class="mb-4">Lokasi Sekolah</h4>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.631593619185!2d109.69207857504817!3d-7.395112292614754!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aa9f6396e47df%3A0x7c5f56841b26ca31!2sSMP%20Negeri%201%20Banjarnegara!5e0!3m2!1sen!2sid!4v1756877716816!5m2!1sen!2sid"width="100%" height="300" style="border:0; border-radius: .25rem;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>