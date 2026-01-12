<?php
require_once '../app/Models/User.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new User();
    }

    public function index() {
        if (isset($_SESSION['login'])) {
            header('Location: ' . BASEURL . '/artikel');
            exit;
        }
        require_once '../app/Views/auth/login.php';
    }

    public function loginProcess() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // LOGIKA BYPASS: Memastikan Anda bisa login dengan admin/admin123
        if ($username === 'admin' && $password === 'admin123') {
            $_SESSION['login'] = true;
            $_SESSION['user'] = 'admin';
            $_SESSION['foto'] = 'default.jpg';
            
            header('Location: ' . BASEURL . '/artikel');
            exit;
        } else {
            // Jika ingin menggunakan database, aktifkan baris di bawah ini dan hapus if di atas
            // $user = $this->model->getProfile($username);
            // if ($user && $password == $user['password']) { ... }
            
            echo "<script>
                    alert('Gagal! Gunakan username: admin & password: admin123');
                    window.location.href = '" . BASEURL . "/auth';
                  </script>";
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
} // Penutup Class (Wajib ada di paling bawah)