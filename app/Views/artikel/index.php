<?php include '../app/Views/layout/header.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top p-3" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(10px);">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#"><i class="fas fa-meteor text-info me-2"></i>RUANG KATA</a>
        <form class="d-flex mx-auto w-50" action="<?= BASEURL ?>/artikel" method="GET">
            <input class="form-control rounded-pill bg-dark text-white border-secondary px-4" type="search" name="keyword" placeholder="Cari di galaksi...">
        </form>
        <div class="navbar-nav">
            <a href="<?= BASEURL ?>/artikel/create" class="btn btn-info rounded-pill px-4 fw-bold">+ Tulis Ide</a>
            <a href="<?= BASEURL ?>/auth/logout" class="nav-link text-danger ms-3"><i class="fas fa-power-off"></i></a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <?php foreach($data['artikels'] as $row) : ?>
        <div class="col-md-4 mb-5" data-aos="fade-up">
            <div class="glass-card h-100 p-0 overflow-hidden">
                <img src="<?= BASEURL ?>/uploads/<?= $row['gambar'] ?>" class="w-100" style="height: 250px; object-fit: cover;">
                <div class="p-4">
                    <h4 class="fw-bold text-info mb-3"><?= $row['judul'] ?></h4>
                    <p class="text-secondary small mb-4"><?= substr($row['isi'], 0, 100) ?>...</p>
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASEURL ?>/artikel/edit/<?= $row['id'] ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">Edit</a>
                        <a href="<?= BASEURL ?>/artikel/delete/<?= $row['id'] ?>" class="text-danger"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../app/Views/layout/footer.php'; ?>