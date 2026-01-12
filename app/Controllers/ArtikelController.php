<?php
require_once '../app/Models/Artikel.php';

class ArtikelController {
    private $model;

    public function __construct() {
        if (!isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
        $this->model = new Artikel();
    }

    // FUNGSI UTAMA UNTUK MENAMPILKAN DAFTAR ARTIKEL
    public function index() {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : null;
        $data['artikels'] = $this->model->getAll($keyword);
        require_once '../app/Views/artikel/index.php';
    }

    public function create() {
        require_once '../app/Views/artikel/create.php';
    }

    public function store() {
        if ($this->model->tambah($_POST, $_FILES['gambar'])) {
            header('Location: ' . BASEURL . '/artikel');
        }
    }

    public function delete($id) {
        if ($this->model->hapus($id)) {
            header('Location: ' . BASEURL . '/artikel');
        }
    }
}