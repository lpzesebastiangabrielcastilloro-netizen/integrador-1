<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    
    private $db;
    private $usuario;
    
   
    public function __construct() {
       
        $database = new Database();
        $this->db = $database->getConnection();
        
   
        $this->usuario = new Usuario($this->db);
    }
  
    public function mostrarLogin() {
        
        
        if (isset($_SESSION['usuario_id'])) {
            header("Location: index.php?action=dashboard");
            exit();
        }
        
        
        require_once __DIR__ . '/../views/login.php';
    }
    
    
    public function procesarLogin() {
        
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: index.php");
            exit();
        }
        
        
        $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        
       
        if (empty($usuario) || empty($password)) {
            $_SESSION['error'] = "Por favor complete todos los campos";
            header("Location: index.php");
            exit();
        }
        
        
        $datos_usuario = $this->usuario->buscarPorUsuario($usuario);
        
        
        if (!$datos_usuario) {
            $_SESSION['error'] = "Usuario o contraseña incorrectos";
            header("Location: index.php");
            exit();
        }
        
        
        if ($datos_usuario['estado'] != 'activo') {
            $_SESSION['error'] = "Usuario inactivo. Contacte al administrador";
            header("Location: index.php");
            exit();
        }
        
        
        if (!$this->usuario->verificarPassword($password, $datos_usuario['password'])) {
            $_SESSION['error'] = "Usuario o contraseña incorrectos";
            
          
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $datos_usuario['id_usuario'], 
                'LOGIN_FALLIDO', 
                'Intento de login con contraseña incorrecta', 
                $ip
            );
            
            header("Location: index.php");
            exit();
        }
        
     
        $_SESSION['usuario_id'] = $datos_usuario['id_usuario'];
        $_SESSION['nombre'] = $datos_usuario['nombre'];
        $_SESSION['apellido'] = $datos_usuario['apellido'];
        $_SESSION['nombre_completo'] = $datos_usuario['nombre'] . ' ' . $datos_usuario['apellido'];
        $_SESSION['cargo'] = $datos_usuario['cargo'];
        $_SESSION['rol'] = $datos_usuario['rol'];
        $_SESSION['usuario'] = $datos_usuario['usuario'];
        $_SESSION['login_time'] = time();
        
       
        $this->usuario->actualizarUltimoAcceso($datos_usuario['id_usuario']);
        
       
        $ip = $_SERVER['REMOTE_ADDR'];
        $this->usuario->registrarAuditoria(
            $datos_usuario['id_usuario'], 
            'LOGIN', 
            'Inicio de sesión exitoso', 
            $ip
        );
        
       
        header("Location: index.php?action=dashboard");
        exit();
    }
    
    
    public function mostrarDashboard() {
        
        // Verificar si hay sesión activa
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php");
            exit();
        }
        
      
        $query_casos = "SELECT COUNT(*) as total FROM casos";
        $result_casos = $this->db->query($query_casos);
        $total_casos = $result_casos ? $result_casos->fetch_assoc()['total'] : 0;
        
        $query_evidencias = "SELECT COUNT(*) as total FROM evidencias";
        $result_evidencias = $this->db->query($query_evidencias);
        $total_evidencias = $result_evidencias ? $result_evidencias->fetch_assoc()['total'] : 0;
        
        $query_usuarios = "SELECT COUNT(*) as total FROM usuarios";
        $result_usuarios = $this->db->query($query_usuarios);
        $total_usuarios = $result_usuarios ? $result_usuarios->fetch_assoc()['total'] : 0;
        
        $query_analisis = "SELECT COUNT(*) as total FROM evidencias WHERE estado_evidencia = 'en_analisis'";
        $result_analisis = $this->db->query($query_analisis);
        $total_en_analisis = $result_analisis ? $result_analisis->fetch_assoc()['total'] : 0;
        
        $query_ultimos_casos = "SELECT 
                                    c.id_caso,
                                    c.numero_caso,
                                    c.tipo_delito,
                                    c.fecha_apertura,
                                    c.estado_caso,
                                    u.nombre,
                                    u.apellido
                                FROM casos c
                                LEFT JOIN usuarios u ON c.id_investigador = u.id_usuario
                                ORDER BY c.fecha_registro DESC
                                LIMIT 5";
        $result_ultimos_casos = $this->db->query($query_ultimos_casos);
        $ultimos_casos = [];
        if ($result_ultimos_casos) {
            while ($row = $result_ultimos_casos->fetch_assoc()) {
                $ultimos_casos[] = $row;
            }
        }
        
        $query_ultimas_evidencias = "SELECT 
                                        e.id_evidencia,
                                        e.codigo_unico,
                                        e.tipo_evidencia,
                                        e.descripcion,
                                        e.estado_evidencia,
                                        e.fecha_recoleccion,
                                        c.numero_caso
                                    FROM evidencias e
                                    LEFT JOIN casos c ON e.id_caso = c.id_caso
                                    ORDER BY e.fecha_registro DESC
                                    LIMIT 5";
        $result_ultimas_evidencias = $this->db->query($query_ultimas_evidencias);
        $ultimas_evidencias = [];
        if ($result_ultimas_evidencias) {
            while ($row = $result_ultimas_evidencias->fetch_assoc()) {
                $ultimas_evidencias[] = $row;
            }
        }
        
        $query_por_delito = "SELECT 
                                tipo_delito,
                                COUNT(*) as cantidad
                            FROM casos
                            GROUP BY tipo_delito
                            ORDER BY cantidad DESC
                            LIMIT 5";
        $result_por_delito = $this->db->query($query_por_delito);
        $casos_por_delito = [];
        if ($result_por_delito) {
            while ($row = $result_por_delito->fetch_assoc()) {
                $casos_por_delito[] = $row;
            }
        }
        
      
        require_once __DIR__ . '/../views/dashboard.php';
    }
    
   
    public function logout() {
        
        $usuario_id = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null;
        
        if ($usuario_id) {
            $ip = $_SERVER['REMOTE_ADDR'];
            $this->usuario->registrarAuditoria(
                $usuario_id, 
                'LOGOUT', 
                'Cierre de sesión', 
                $ip
            );
        }
        
        session_unset();
        session_destroy();
        
        header("Location: index.php");
        exit();
    }
}
?>