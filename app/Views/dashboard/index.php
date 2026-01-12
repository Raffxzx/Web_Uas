<?php include '../app/Views/layout/header.php'; ?>
<?php include '../app/Views/layout/navbar.php'; ?>

<div class="container mt-5">
    <div class="row mb-4" data-aos="fade-down">
        <div class="col">
            <h2 class="fw-800 text-info"><i class="fas fa-chart-pie me-3"></i>STATISTIK <span class="text-white">GALAKSI</span></h2>
            <p class="text-secondary">Pantau pertumbuhan ide dan pengetahuanmu di sini.</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="glass-premium p-4 text-center">
                <i class="fas fa-newspaper fa-3x text-info mb-3"></i>
                <h4 class="text-secondary small uppercase">Total Artikel</h4>
                <h1 class="fw-bold"><?= $data['total_artikel'] ?></h1>
            </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="glass-premium p-4 text-center">
                <i class="fas fa-eye fa-3x text-purple mb-3" style="color: #6e45e2;"></i>
                <h4 class="text-secondary small uppercase">Total Pembaca</h4>
                <h1 class="fw-bold">1,204</h1> </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
            <div class="glass-premium p-4 text-center">
                <i class="fas fa-users fa-3x text-success mb-3"></i>
                <h4 class="text-secondary small uppercase">Kontributor</h4>
                <h1 class="fw-bold">1</h1>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-8" data-aos="fade-right">
            <div class="glass-premium p-4 h-100">
                <h5 class="mb-4 fw-bold"><i class="fas fa-chart-line me-2 text-info"></i>Aktivitas Penulisan</h5>
                <canvas id="neonChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-left">
            <div class="glass-premium p-4 h-100">
                <h5 class="mb-4 fw-bold"><i class="fas fa-history me-2 text-info"></i>Terbaru</h5>
                <ul class="list-unstyled">
                    <?php foreach(array_slice($data['artikels'], 0, 4) as $art) : ?>
                        <li class="mb-3 d-flex align-items-center">
                            <div class="p-2 bg-dark rounded-circle me-3"><i class="fas fa-file-alt text-info"></i></div>
                            <div>
                                <p class="mb-0 small fw-bold"><?= $art['judul'] ?></p>
                                <span class="text-muted" style="font-size: 10px;"><?= $art['created_at'] ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('neonChart').getContext('2d');
    
    // Gradient untuk Grafik
    const blueGradient = ctx.createLinearGradient(0, 0, 0, 400);
    blueGradient.addColorStop(0, 'rgba(0, 210, 255, 0.5)');
    blueGradient.addColorStop(1, 'rgba(0, 210, 255, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Postingan Artikel',
                data: [2, 5, 3, 8, 4, <?= $data['total_artikel'] ?>],
                borderColor: '#00d2ff',
                backgroundColor: blueGradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#00d2ff',
                pointBorderColor: '#fff',
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#888' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#888' }
                }
            }
        }
    });
</script>

<?php include '../app/Views/layout/footer.php'; ?>