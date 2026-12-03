<?php
//admin_cbba
require_once "config/conexion.php";
$conexion = (new Conexion())->conectar();
$password = "admin_123"; //usar la contraseña de la base de datos
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$sql = "UPDATE usuario

SET password_usuario = :password 
WHERE nombre_usuario = :nombreUsuario"; //password contraseña antigua

$stmt = $conexion->prepare($sql);
$stmt->execute([

    ":password" => $passwordHash,
    ":nombreUsuario" => "admin_cbba"

]);
if ($stmt->rowCount() > 0) {
    echo "Contraseña actualizada correctamente.";
} else {
    echo "No se actualizó ningún registro. Comprueba el usuario.";
}
//vendedor_paola
require_once "config/conexion.php";
$conexion = (new Conexion())->conectar();
$password = "vendedor_456"; //usar la contraseña de la base de datos
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$sql = "UPDATE usuario

SET password_usuario = :password 
WHERE nombre_usuario = :nombreUsuario"; //password contraseña antigua

$stmt = $conexion->prepare($sql);
$stmt->execute([

    ":password" => $passwordHash,
    ":nombreUsuario" => "vendedor_paola"

]);
if ($stmt->rowCount() > 0) {
    echo "Contraseña actualizada correctamente.";
} else {
    echo "No se actualizó ningún registro. Comprueba el usuario.";
}
//cliente_brayan
require_once "config/conexion.php";
$conexion = (new Conexion())->conectar();
$password = "cliente_789"; //usar la contraseña de la base de datos
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$sql = "UPDATE usuario

SET password_usuario = :password 
WHERE nombre_usuario = :nombreUsuario"; //password: contraseña antigua

$stmt = $conexion->prepare($sql);
$stmt->execute([

    ":password" => $passwordHash,
    ":nombreUsuario" => "cliente_brayan"

]);
if ($stmt->rowCount() > 0) {
    echo "Contraseña actualizada correctamente.";
} else {
    echo "No se actualizó ningún registro. Comprueba el usuario.";
}
