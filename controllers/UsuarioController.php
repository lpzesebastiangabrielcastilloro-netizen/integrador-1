<?php


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    
    private $db;
    private $usuario;
    
  
    public function __construct() {
        
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php");
            exit();
        }
        

        $database = new Database();
        $this->db = $database->getConnection();
        
  
        $this->usuario = new Usuario($this->db);
    }
    
  
    public function listar() {
        
       
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para acceder a esta sección";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
    
        $usuarios = $this->usuario->listarTodos();
        
        
        require_once __DIR__ . '/../views/usuarios/listar.php';
    }
    
 
    public function crear() {
        
        
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para acceder a esta sección";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        
        require_once __DIR__ . '/../views/usuarios/crear.php';
    }
    
   
    public function guardar() {
        
        
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para realizar esta acción";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
        

        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $ci = trim($_POST['ci']);
        $cargo = trim($_POST['cargo']);
        $rol = trim($_POST['rol']);
        $usuario = trim($_POST['usuario']);
        $password = trim($_POST['password']);
        $email = trim($_POST['email']);
        $estado = trim($_POST['estado']);
        
        
        if (empty($nombre) || empty($apellido) || empty($ci) || empty($usuario) || empty($password)) {
            $_SESSION['error'] = "Todos los campos marcados son obligatorios";
            header("Location: index.php?controller=usuario&action=crear");
            exit();
        }
        
        
        if ($this->usuario->existeUsuario($usuario)) {
            $_SESSION['error'] = "El nombre de usuario ya está en uso";
            header("Location: index.php?controller=usuario&action=crear");
            exit();
        }
        
        
        if ($this->usuario->existeCI($ci)) {
            $_SESSION['error'] = "El número de CI ya está registrado";
            header("Location: index.php?controller=usuario&action=crear");
            exit();
        }
        
        
        $this->usuario->nombre = $nombre;
        $this->usuario->apellido = $apellido;
        $this->usuario->ci = $ci;
        $this->usuario->cargo = $cargo;
        $this->usuario->rol = $rol;
        $this->usuario->usuario = $usuario;
        $this->usuario->password = $password;
        $this->usuario->email = $email;
        $this->usuario->estado = $estado;
        
        
        if ($this->usuario->crear()) {
            
            
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $_SESSION['usuario_id'],
                'CREATE_USUARIO',
                "Usuario creado: $usuario ($nombre $apellido)",
                $ip
            );
            
            $_SESSION['success'] = "Usuario creado exitosamente";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
            
        } else {
            $_SESSION['error'] = "Error al crear el usuario";
            header("Location: index.php?controller=usuario&action=crear");
            exit();
        }
    }
    
   
    public function editar() {
        
        
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para acceder a esta sección";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if ($id == 0) {
            $_SESSION['error'] = "ID de usuario inválido";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
        
        
        $usuario_data = $this->usuario->obtenerPorId($id);
        
        if (!$usuario_data) {
            $_SESSION['error'] = "Usuario no encontrado";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
    
        require_once __DIR__ . '/../views/usuarios/editar.php';
    }
    
    
    public function actualizar() {
        
        
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para realizar esta acción";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
        
      
        $id = intval($_POST['id_usuario']);
        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $ci = trim($_POST['ci']);
        $cargo = trim($_POST['cargo']);
        $rol = trim($_POST['rol']);
        $usuario = trim($_POST['usuario']);
        $email = trim($_POST['email']);
        $estado = trim($_POST['estado']);
        
    
        if (empty($nombre) || empty($apellido) || empty($ci) || empty($usuario)) {
            $_SESSION['error'] = "Todos los campos marcados son obligatorios";
            header("Location: index.php?controller=usuario&action=editar&id=$id");
            exit();
        }
        
       
        if ($this->usuario->existeUsuario($usuario, $id)) {
            $_SESSION['error'] = "El nombre de usuario ya está en uso";
            header("Location: index.php?controller=usuario&action=editar&id=$id");
            exit();
        }
        
        
        if ($this->usuario->existeCI($ci, $id)) {
            $_SESSION['error'] = "El número de CI ya está registrado";
            header("Location: index.php?controller=usuario&action=editar&id=$id");
            exit();
        }
        
    
        $this->usuario->id_usuario = $id;
        $this->usuario->nombre = $nombre;
        $this->usuario->apellido = $apellido;
        $this->usuario->ci = $ci;
        $this->usuario->cargo = $cargo;
        $this->usuario->rol = $rol;
        $this->usuario->usuario = $usuario;
        $this->usuario->email = $email;
        $this->usuario->estado = $estado;
        
       
        if ($this->usuario->actualizar()) {
            
            
            if (!empty($_POST['nueva_password'])) {
                $nueva_password = trim($_POST['nueva_password']);
                $this->usuario->actualizarPassword($id, $nueva_password);
            }
            
           
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $_SESSION['usuario_id'],
                'UPDATE_USUARIO',
                "Usuario actualizado: $usuario ($nombre $apellido)",
                $ip
            );
            
            $_SESSION['success'] = "Usuario actualizado exitosamente";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
            
        } else {
            $_SESSION['error'] = "Error al actualizar el usuario";
            header("Location: index.php?controller=usuario&action=editar&id=$id");
            exit();
        }
    }
    
 
    public function eliminar() {
        
    
        if ($_SESSION['rol'] != 'administrador') {
            $_SESSION['error'] = "No tiene permisos para realizar esta acción";
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if ($id == 0) {
            $_SESSION['error'] = "ID de usuario inválido";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
        
        if ($id == $_SESSION['usuario_id']) {
            $_SESSION['error'] = "No puede eliminarse a sí mismo";
            header("Location: index.php?controller=usuario&action=listar");
            exit();
        }
        
        $usuario_data = $this->usuario->obtenerPorId($id);
        
    
        if ($this->usuario->eliminar($id)) {
            
         
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $_SESSION['usuario_id'],
                'DELETE_USUARIO',
                "Usuario eliminado: " . $usuario_data['usuario'] . " (" . $usuario_data['nombre'] . " " . $usuario_data['apellido'] . ")",
                $ip
            );
            
            $_SESSION['success'] = "Usuario eliminado exitosamente";
        } else {
            $_SESSION['error'] = "Error al eliminar el usuario";
        }
        
        header("Location: index.php?controller=usuario&action=listar");
        exit();
    }
    

    public function cambiarEstado() {
        
    
        if ($_SESSION['rol'] != 'administrador') {
            echo json_encode(['success' => false, 'message' => 'Sin permisos']);
            exit();
        }
        
     
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $estado = isset($_POST['estado']) ? trim($_POST['estado']) : '';
        
        if ($id == 0 || empty($estado)) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            exit();
        }
        
        if ($this->usuario->cambiarEstado($id, $estado)) {
            
           
            $usuario_data = $this->usuario->obtenerPorId($id);
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $_SESSION['usuario_id'],
                'CAMBIO_ESTADO_USUARIO',
                "Estado cambiado a '$estado' para: " . $usuario_data['usuario'],
                $ip
            );
            
            echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
        }
        
        exit();
    }
}
?>