<?php

session_start();


$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';


switch ($controller) {
    
    case 'auth':

        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        
        switch ($action) {
            case 'login':
                $authController->mostrarLogin();
                break;
            case 'procesarLogin':
                $authController->procesarLogin();
                break;
            case 'dashboard':
                $authController->mostrarDashboard();
                break;
            case 'logout':
                $authController->logout();
                break;
            default:
                $authController->mostrarLogin();
                break;
        }
        break;
    
    case 'usuario':
    
        require_once __DIR__ . '/controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        
        switch ($action) {
            case 'listar':
                $usuarioController->listar();
                break;
            case 'crear':
                $usuarioController->crear();
                break;
            case 'guardar':
                $usuarioController->guardar();
                break;
            case 'editar':
                $usuarioController->editar();
                break;
            case 'actualizar':
                $usuarioController->actualizar();
                break;
            case 'eliminar':
                $usuarioController->eliminar();
                break;
            case 'cambiarEstado':
                $usuarioController->cambiarEstado();
                break;
            default:
                $usuarioController->listar();
                break;
        }
        break;
    
    default:
      
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        $authController->mostrarLogin();
        break;
}
?>