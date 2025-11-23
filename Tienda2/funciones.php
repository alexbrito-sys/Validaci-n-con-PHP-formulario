<?php
function limpiar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

function validarUsuario($usuario) {
    if (empty($usuario)) return "El usuario no puede estar vacío.";
    if (strlen($usuario) < 4) return "El usuario debe tener mínimo 4 caracteres.";
    return "";
}

function validarClave($clave) {
    if (empty($clave)) return "La clave no puede estar vacía.";
    if (strlen($clave) < 6) return "La clave debe tener mínimo 6 caracteres.";
    return "";
}
?>
