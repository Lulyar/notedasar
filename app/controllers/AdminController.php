<?php
include_once 'config/database.php';
include_once 'app/models/AdminModel.php';

class AdminController
{
    private $adminModel;
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->adminModel = new AdminModel($this->db);
    }

    // Menampilkan halaman login
    public function index()
    {
        if (isset($_SESSION['admin_id'])) {
            header("Location: index.php?act=dashboard");
            exit;
        }
        include 'app/views/auth/login.php';
    }

    // Menampilkan halaman dashboard (Hanya bisa diakses jika login)
    public function dashboard()
    {
        if (!isset($_SESSION['admin_id'])) {
            header("Location: index.php");
            exit;
        }
        include 'app/views/dashboard/index.php';
    }

    // Menampilkan halaman register
    public function viewRegister()
    {
        include 'app/views/auth/register.php';
    }

    // Proses Register
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($this->adminModel->register($username, $password)) {
                $success = "Registrasi berhasil! Silakan login.";
                include 'app/views/auth/login.php';
            } else {
                $error = "Gagal mendaftar. Username mungkin sudah dipakai.";
                include 'app/views/auth/register.php';
            }
        }
    }

    // Proses Login
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $admin = $this->adminModel->login($username, $password);

            if ($admin) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['username'] = $admin['username'];
                header("Location: index.php?act=dashboard");
            } else {
                $error = "Username atau Password salah!";
                include 'app/views/auth/login.php';
            }
        }
    }

    // Proses Logout
    public function logout()
    {
        session_destroy();
        header("Location: index.php");
    }
}
