
<?php

// Configurar la duración de la sesión: 40 minutos
$duracion = 40 * 60;

// Configurar la duración de la sesión en el servidor
ini_set('session.gc_maxlifetime', $duracion);

// Configurar la cookie de sesión
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Iniciar la sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Comprobar si han pasado más de 40 minutos
if (
    isset($_SESSION['ultimo_acceso']) &&
    time() - $_SESSION['ultimo_acceso'] > $duracion
) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}

// Actualizar el último acceso
$_SESSION['ultimo_acceso'] = time();

// Renovar la cookie para mantener los 40 minutos
setcookie(session_name(), session_id(), [
    'expires' => time() + $duracion,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);

?>
