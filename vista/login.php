<?php
require_once __DIR__ . "/../controlador/UsuarioControlador.php";
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombreUsuario = trim($_POST["nombreUsuario"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($nombreUsuario === "" || $password === "") {
        $mensaje = "Debes completar todos los campos.";
    } else {
        $controller = new UsuarioControlador();
        $resultado = $controller->autenticar(
            $nombreUsuario,
            $password
        );
        if ($resultado) {
            $mensaje = "Credenciales correctas. Bienvenido, "

                . htmlspecialchars($resultado["nombre_usuario"]);
        } else {
            $mensaje = "Usuario o contraseña incorrectos, o cuenta inactiva.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - Tienda</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

        rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-
vh-100">

        <div class="card shadow p-4" style="width: 400px;">
            <div class="card-body">
                <h2 class="text-center mb-4">Iniciar sesión</h2>
                <?php if ($mensaje !== ""): ?>
                    <div class="alert alert-info">
                        <?= $mensaje ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="nombreUsuario" class="form-label">
                            Nombre de usuario
                        </label>
                        <input type="text"
                            class="form-control"
                            id="nombreUsuario"
                            name="nombreUsuario"
                            required>

                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Contraseña
                        </label>
                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required>

                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Ingresar
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>