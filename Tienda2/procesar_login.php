<?php
require "funciones.php";

$usuario = limpiar($_POST["usuario"]);
$clave   = limpiar($_POST["clave"]);

$errorUsuario = validarUsuario($usuario);
$errorClave   = validarClave($clave);

if ($errorUsuario || $errorClave) {
    echo "<h3>Errores encontrados:</h3>";
    if ($errorUsuario) echo "<p>$errorUsuario</p>";
    if ($errorClave) echo "<p>$errorClave</p>";
    echo "<a href='login.html'>Volver</a>";
    exit;
}

echo "<h3>Datos válidos. Bienvenido, $usuario</h3>";
?>
