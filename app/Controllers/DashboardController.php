<?php
require_once '../app/Models/Artikel.php';

class DashboardController {
    public function __construct() {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index() {
        $model = new Artikel();
        // Mengambil data untuk statistik
        $data['total_artikel'] = count($model->getAll());
        $data['artikels'] = $model->getAll(); // Untuk list aktivitas terbaru
        
        require_once '../app/Views/dashboard/index.php';
    }
}