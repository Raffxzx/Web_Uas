<?php include '../app/Views/layout/header.php'; ?>
<?php include '../app/Views/layout/navbar.php'; ?>

<div class="container mt-5 page-transition">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card glass-card p-4" data-aos="zoom-in">
                <h3 class="mb-4 text-info"><i class="fas fa-edit me-2"></i>Edit Artikel</h3>
                <form action="<?= BASEURL ?>/artikel/update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $data['artikel']['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control bg-transparent text-white border-secondary" value="<?= $data['artikel']['judul'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Isi</label>
                        <textarea name="isi" class="form-control bg-transparent text-white border-secondary" rows="5" required><?= $data['artikel']['isi'] ?></textarea>
                    </div>

                    <div class="mb-4">
                        <p class="small text-secondary">Gambar saat ini: <?= $data['artikel']['gambar'] ?></p>
                        <label class="form-label">Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
                        <input type="file" name="gambar" class="form-control bg-transparent text-white border-secondary">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= BASEURL ?>/artikel" class="btn btn-outline-secondary rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-galaxy">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/Views/layout/footer.php'; ?>