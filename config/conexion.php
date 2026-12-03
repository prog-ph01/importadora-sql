<?php
class Conexion
{

    private $host = "localhost";
    private $db = "importadora";
    private $usuario = "root";
    private $contrasena = "";
    public function conectar()
    {

        try {
            $conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4",
                $this->usuario,
                $this->contrasena
            );
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $conexion;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
