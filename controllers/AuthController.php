<?php
class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new UserModel($db);
    }

    public function login() {
        if($_POST) {
            $this->userModel->email = $_POST['email'];
            $this->userModel->kata_sandi = $_POST['password'];

            if($this->userModel->login()) {
                $_SESSION['user_id'] = $this->userModel->id_pengguna;
                $_SESSION['name'] = $this->userModel->nama_lengkap;
                $_SESSION['role'] = $this->userModel->peran;
                $_SESSION['profile_complete'] = false; // logic to check if medical data exists
                
                // quick check if profile data exists
                $profile = $this->userModel->getProfile();
                if($profile['berat_badan'] > 0) $_SESSION['profile_complete'] = true;

                if($_SESSION['role'] == 'admin') {
                    header("Location: index.php?page=admin");
                } else {
                    header("Location: index.php?page=dashboard");
                }
            } else {
                $error = "Email atau password salah!";
                include 'views/auth/login.php';
            }
        } else {
            include 'views/auth/login.php';
        }
    }

    public function register() {
        if($_POST) {
            $this->userModel->nama_lengkap = $_POST['name'];
            $this->userModel->email = $_POST['email'];
            $this->userModel->kata_sandi = $_POST['password'];
            // Peran defaults to 'pelanggan' in model if null
            
            if($this->userModel->register()) {
                header("Location: index.php?page=auth&action=login");
            } else {
                $error = "Registrasi gagal! Email mungkin sudah terdaftar.";
                include 'views/auth/register.php';
            }
        } else {
            include 'views/auth/register.php';
        }
    }

    public function registerAdmin() {
        if($_POST) {
            $this->userModel->nama_lengkap = $_POST['name'];
            $this->userModel->email = $_POST['email'];
            $this->userModel->kata_sandi = $_POST['password'];
            $this->userModel->peran = 'admin';
            
            if($this->userModel->register()) {
                header("Location: index.php?page=auth&action=login");
            } else {
                $error = "Registrasi Admin gagal! Email mungkin sudah terdaftar.";
                include 'views/auth/register_admin.php';
            }
        } else {
            include 'views/auth/register_admin.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
?>
