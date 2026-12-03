<?php

require_once __DIR__ . "/../modelo/Usuario.php";

class UsuarioControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }
    public function buscarUsuario($nombreUsuario)
    {
        return $this->modelo->obtenerPorNombreUsuario($nombreUsuario);
    }

    public function autenticar($nombreUsuario, $password)
    {
        return $this->modelo->verificarCredenciales($nombreUsuario, $password);
    }
}
