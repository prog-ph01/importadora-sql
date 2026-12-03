<?php

require_once "modelo/Usuario.php";

$usuario = new Usuario();

$resultado = $usuario->obtenerPorNombreUsuario("admin_cbba");

if ($resultado) {
    echo "Usuario Encontrado: " . $resultado["nombre_usuario"];
} else {
    echo "Usuario no existe";
}
?>