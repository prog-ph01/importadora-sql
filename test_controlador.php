<?php

require_once "controlador/UsuarioControlador.php";

$controlador = new UsuarioControlador();

$resultado = $controlador->buscarUsuario("admin_cbba");

if ($resultado) {
    echo "Usuario recuperado desde el controlador: <br>";
    echo "Nombre: " . $resultado["nombre_usuario"] . "<br>";
    echo "Rol: " . $resultado["rol_usuario"];
} else {
    echo "Usuario no existe";
}
