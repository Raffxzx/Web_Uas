<nav class="navbar navbar-expand-lg sticky-top py-3" style="background: rgba(0,0,0,0.8); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(255,255,255,0.1);">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-white" href="<?= BASEURL ?>/artikel">
            <i class="fas fa-rocket text-info me-2"></i>RK
        </a>
        
        <div class="d-flex align-items-center ms-auto">
            <a href="<?= BASEURL ?>/artikel/create" class="btn btn-outline-info rounded-pill btn-sm px-4 me-3">+ Tulis Ide</a>
            
            <div class="dropdown">
                <div class="dropdown-toggle" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <img src="<?= BASEURL ?>/uploads/profile/<?= $_SESSION['foto'] ?? 'default.jpg' ?>" 
                         class="rounded-circle border border-info" width="40" height="40" style="object-fit: cover;">
                </div>

                <ul class="dropdown-menu dropdown-menu-dark mt-3 shadow-lg border-secondary">
                    <li><a class="dropdown-item" href="<?= BASEURL ?>/auth/profile"><i class="fas fa-user-circle me-2"></i> Profil Saya</a></li>
                    <li><hr class="dropdown-divider border-secondary"></li>
                    <li><a class="dropdown-item text-danger" href="<?= BASEURL ?>/auth/logout"><i class="fas fa-power-off me-2"></i> Keluar</a></li>
                </ul>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                 <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASEURL ?>/artikel">Beranda</a>
                    </li>
                 <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASEURL ?>/dashboard">Dashboard</a>
                    </li>
                </ul>
            </div>
        </div>S
    </div>
</nav>