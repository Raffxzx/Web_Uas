<?php include '../app/Views/layout/header.php'; ?>
<style>
    body {
        background: radial-gradient(circle at center, #1a1a2e 0%, #000 100%) !important;
        height: 100vh; display: flex; align-items: center; justify-content: center;
    }
    .login-card {
        background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 40px;
        padding: 50px; width: 400px; text-align: center;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }
    .astro-float { animation: float 3s ease-in-out infinite; color: #00d2ff; }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
</style>

<div class="login-card" data-aos="zoom-in">
    <div class="astro-float mb-4">
        <i class="fas fa-user-astronaut fa-4x"></i>
    </div>
    <h1 class="fw-bold text-white mb-1">RUANG <span class="text-info">KATA</span></h1>
    <p class="text-secondary small mb-4">TEMUKAN INSPIRASIMU</p>

    <form action="<?= BASEURL ?>/auth/loginProcess" method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control rounded-pill bg-dark text-white border-secondary px-4 py-2" placeholder="Username" required>
        </div>
        <div class="mb-4">
            <input type="password" name="password" class="form-control rounded-pill bg-dark text-white border-secondary px-4 py-2" placeholder="Password" required>
        </div>
        <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2 text-white shadow-lg">LOGIN</button>
    </form>
</div>
<?php include '../app/Views/layout/footer.php'; ?>