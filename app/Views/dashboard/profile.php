<?php include '../app/Views/layout/header.php'; ?>
<?php include '../app/Views/layout/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6" data-aos="zoom-in">
            <div class="glass-card p-5 text-center">
                <h2 class="fw-bold mb-4 text-info">PROFIL <span class="text-white">PENJELAJAH</span></h2>
                
                <div class="position-relative d-inline-block mb-4">
                    <img src="<?= BASEURL ?>/uploads/profile/<?= $data['user']['foto_profil'] ?? 'default.jpg' ?>" 
                         class="rounded-circle border border-info shadow-lg" 
                         width="150" height="150" style="object-fit: cover;">
                    <div class="position-absolute bottom-0 end-0">
                        <label for="foto" class="btn btn-info btn-sm rounded-circle"><i class="fas fa-camera text-white"></i></label>
                    </div>
                </div>

                <h3 class="fw-bold"><?= $data['user']['username'] ?></h3>
                <p class="text-secondary small mb-4">ID Anggota: #<?= $data['user']['id'] ?></p>

                <form action="<?= BASEURL ?>/auth/uploadFoto" method="POST" enctype="multipart/form-data">
                    <input type="file" name="foto" id="foto" class="d-none" onchange="this.form.submit()">
                    <div class="glass p-3 mb-4 text-start">
                        <p class="mb-1 small text-info">Status</p>
                        <p class="mb-0 fw-bold">Penulis Galaksi Aktif</p>
                    </div>
                </form>

                <div class="d-grid">
                    <a href="<?= BASEURL ?>/artikel" class="btn btn-galaxy py-2">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../app/Views/layout/footer.php'; ?>