<?php

session_start();

include_once 'app/controllers/AdminController.php';

$action = isset($_GET['act']) ? $_GET['act'] : 'login';
$controller = new AdminController();

switch ($action) {
    case 'register' :
        $controller->viewRegister();
        break;

        case 'register-process':
            $controller->register();
            break;
            
        case'login':
            $controller->login();
            break;
            
        case'login-process';
            $controller->loginprocess();
            break;

        case'dashboard';
        $controller->dashboard();
        break;

        case'logout';
        $controller->logout();
        break;
        
        default:
        $controller->index();
        break;

        
}
?>