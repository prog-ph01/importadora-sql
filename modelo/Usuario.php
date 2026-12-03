<?php
require_once __DIR__ . "/../config/conexion.php";

class Usuario
{  //atributos
    private $conexion;
    //constructor
    public function __construct()
    {
        $this->conexion = (new Conexion())->conectar();
    } //método que devuelve toda la información de un usuario utilizando el nombre para buscar
    public function obtenerPorNombreUsuario($nombreUsuario)
    {
        $sql = "SELECT * FROM usuario WHERE nombre_usuario = :nombreUsuario";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(":nombreUsuario", $nombreUsuario);

        $stmt->execute();

        return $stmt->fetch();
    }
    public function verificarCredenciales($nombreUsuario, $password)
    {
        $usuario = $this->obtenerPorNombreUsuario("nombreUsuario");
        if (!$usuario) {
            return false;
        }
        if ($usuario["estado_usuario"] != 1) {
            return false;
        }
        if (!password_verify($password, $usuario["password_usuario"])) {
            return false;
        }
        return $usuario;
    }
}
