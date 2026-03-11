<?php
session_start();

include_once 'app/controllers/AdminController.php';
include_once 'app/controllers/KategoriController.php';
include_once 'app/controllers/CatatanController.php';

$action = isset($_GET['act']) ? $_GET['act'] : 'login';
$AdminController = new AdminController();
$KategoriController = new KategoriController();
$CatatanController = new CatatanController();

switch ($action) {
    // === RUTE ADMIN ===
    case 'register':
        $AdminController->viewRegister();
        break;
    case 'register-process':
        $AdminController->register();
        break;
    case 'login':
        $AdminController->index();
        break;
    case 'login-process':
        $AdminController->login();
        break;
    case 'dashboard':
        $AdminController->dashboard();
        break;
    case 'logout':
        $AdminController->logout();
        break;

    // === RUTE KATEGORI ===
    case 'kategori':
        $KategoriController->index();
        break;
    case 'kategori-tambah':
        $KategoriController->tambah();
        break;
    case 'kategori-tambah-proses':
        $KategoriController->tambahproses();
        break;
    case 'kategori-edit':
        $KategoriController->edit();
        break;
    case 'kategori-edit-proses':
        $KategoriController->editproses();
        break;
    case 'kategori-hapus':
        $KategoriController->hapus();
        break;

    // === RUTE CATATAN ===
    case 'catatan':
        $CatatanController->index();
        break;
    case 'catatan-tambah':
        $CatatanController->tambah();
        break;
    case 'catatan-tambah-proses':
        $CatatanController->tambahproses();
        break;
    case 'catatan-edit':
        $CatatanController->edit();
        break;
    case 'catatan-edit-proses':
        $CatatanController->editproses();
        break;
    case 'catatan-hapus':
        $CatatanController->hapus();
        break;

    default:
        $AdminController->index();
        break;
}
