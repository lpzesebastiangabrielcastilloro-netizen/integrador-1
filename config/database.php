<?php


class Database {
    
   
    private $host = "localhost";
    private $db_name = "cadena_custodia_inte";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    
    public $conn;
    

    public function getConnection() {
        
        $this->conn = null;
        
        try {
         
            $this->conn = new mysqli(
                $this->host, 
                $this->username, 
                $this->password, 
                $this->db_name
            );
            
           
            if ($this->conn->connect_error) {
                throw new Exception("Error de conexión: " . $this->conn->connect_error);
            }
            
         
            $this->conn->set_charset($this->charset);
            
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>