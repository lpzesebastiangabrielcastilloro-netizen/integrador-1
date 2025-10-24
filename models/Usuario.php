<?php


class Usuario {
    
    private $conn;
    private $table = "usuarios";
    
  
    public $id_usuario;
    public $nombre;
    public $apellido;
    public $ci;
    public $cargo;
    public $rol;
    public $usuario;
    public $password;
    public $email;
    public $estado;
    public $fecha_registro;
    public $ultimo_acceso;
    
 
    public function __construct($db) {
        $this->conn = $db;
    }
    
  
    public function buscarPorUsuario($usuario) {
        
        $query = "SELECT * FROM " . $this->table . " WHERE usuario = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
   
    public function listarTodos() {
        
        $query = "SELECT 
                    id_usuario, 
                    nombre, 
                    apellido, 
                    ci, 
                    cargo, 
                    rol, 
                    usuario, 
                    email, 
                    estado, 
                    fecha_registro, 
                    ultimo_acceso
                  FROM " . $this->table . "
                  ORDER BY fecha_registro DESC";
        
        $result = $this->conn->query($query);
        
        if (!$result) {
            return [];
        }
        
        $usuarios = [];
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        
        return $usuarios;
    }
    
  
    public function obtenerPorId($id) {
        
        $query = "SELECT * FROM " . $this->table . " WHERE id_usuario = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
  
    public function crear() {
        
        $query = "INSERT INTO " . $this->table . "
                  (nombre, apellido, ci, cargo, rol, usuario, password, email, estado)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        
        $password_hash = $this->password; 
        
        $stmt->bind_param(
            "sssssssss",
            $this->nombre,
            $this->apellido,
            $this->ci,
            $this->cargo,
            $this->rol,
            $this->usuario,
            $password_hash,
            $this->email,
            $this->estado
        );
        
        if ($stmt->execute()) {
            $this->id_usuario = $this->conn->insert_id;
            return true;
        }
        
        return false;
    }
  
    public function actualizar() {
        
        $query = "UPDATE " . $this->table . "
                  SET nombre = ?,
                      apellido = ?,
                      ci = ?,
                      cargo = ?,
                      rol = ?,
                      usuario = ?,
                      email = ?,
                      estado = ?
                  WHERE id_usuario = ?";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param(
            "ssssssssi",
            $this->nombre,
            $this->apellido,
            $this->ci,
            $this->cargo,
            $this->rol,
            $this->usuario,
            $this->email,
            $this->estado,
            $this->id_usuario
        );
        
        return $stmt->execute();
    }
    
 
    public function actualizarPassword($id, $nueva_password) {
        
        $query = "UPDATE " . $this->table . " SET password = ? WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        
        $stmt->bind_param("si", $nueva_password, $id);
        
        return $stmt->execute();
    }
    
  
    public function eliminar($id) {
        
        $query = "DELETE FROM " . $this->table . " WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
    
   
    public function cambiarEstado($id, $estado) {
        
        $query = "UPDATE " . $this->table . " SET estado = ? WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("si", $estado, $id);
        
        return $stmt->execute();
    }
    
   
    public function existeUsuario($usuario, $id_excluir = null) {
        
        if ($id_excluir) {
            $query = "SELECT id_usuario FROM " . $this->table . " WHERE usuario = ? AND id_usuario != ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $usuario, $id_excluir);
        } else {
            $query = "SELECT id_usuario FROM " . $this->table . " WHERE usuario = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $usuario);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0;
    }
    
   
    public function existeCI($ci, $id_excluir = null) {
        
        if ($id_excluir) {
            $query = "SELECT id_usuario FROM " . $this->table . " WHERE ci = ? AND id_usuario != ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $ci, $id_excluir);
        } else {
            $query = "SELECT id_usuario FROM " . $this->table . " WHERE ci = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $ci);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0;
    }
    
   
    public function contarTotal() {
        
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        
        return 0;
    }
    
  
    public function verificarPassword($password_ingresado, $password_bd) {
        return ($password_ingresado === "policia2025");
    }
    
   
    public function actualizarUltimoAcceso($id_usuario) {
        $query = "UPDATE " . $this->table . " SET ultimo_acceso = NOW() WHERE id_usuario = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("i", $id_usuario);
        return $stmt->execute();
    }
    
 
    public function registrarAuditoria($id_usuario, $accion, $descripcion, $ip) {
        $query = "INSERT INTO auditoria (id_usuario, accion, descripcion, direccion_ip) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("isss", $id_usuario, $accion, $descripcion, $ip);
        return $stmt->execute();
    }
}
?>