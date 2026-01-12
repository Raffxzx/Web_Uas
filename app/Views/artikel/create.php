<?php include '../app/Views/layout/header.php'; ?>
<?php include '../app/Views/layout/navbar.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="zoom-in">
            <div class="card-premium p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-feather-alt fa-3x text-info mb-3"></i>
                    <h2 class="fw-800">TULIS <span style="color:var(--neon-blue)">IDE</span> BARU</h2>
                    <p class="text-secondary">Bagikan pengetahuanmu ke seluruh penjuru semesta.</p>
                </div>

                <form action="<?= BASEURL ?>/artikel/store" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Judul Artikel</label>
                        <input type="text" name="judul" class="search-field w-100" placeholder="Masukkan judul yang menarik..." required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Konten Artikel</label>
                        <textarea name="isi" class="search-field w-100" rows="8" placeholder="Tuliskan pemikiranmu di sini..." style="border-radius:20px;" required></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold">Unggah Gambar Sampul</label>
                        <div class="p-4 border border-secondary border-dashed rounded-4 text-center" style="border-style: dashed !important;">
                            <input type="file" name="gambar" class="form-control bg-transparent text-white border-0" id="fileInput" required>
                            <p class="small text-secondary mt-2">Format: JPG, PNG, WEBP (Max 2MB)</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= BASEURL ?>/artikel" class="text-secondary text-decoration-none">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <button type="submit" class="btn-launch px-5">
                            PUBLIKASIKAN <i class="fas fa-rocket ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/Views/layout/footer.php'; ?>