
<?php

// Cargar la configuración de sesiones y cookies
require_once 'sesion.php';

// Cargar la conexión a la base de datos
require_once 'database.php';

// Comprobar que se han enviado los datos del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

// Recoger los datos del formulario
$correo = trim($_POST['correo'] ?? '');
$password = $_POST['password'] ?? '';

// Validar campos
if ($correo === '' || $password === '') {
    die('Debes rellenar todos los campos.');
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die('El correo electrónico no es válido.');
}

try {

    // Buscar el usuario por su correo
    $sql = "SELECT id, nombre, email, password
            FROM users
            WHERE email = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$correo]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Comprobar usuario y contraseña
    if ($usuario && password_verify($password, $usuario['password'])) {

        // Crear una nueva sesión segura
        session_regenerate_id(true);

        // Guardar información del usuario
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_email'] = $usuario['email'];

        // Guardar la hora de la última actividad
        $_SESSION['ultimo_acceso'] = time();

        // Entrar en la página principal
        header('Location: index.php');
        exit;

    } else {

        // Credenciales incorrectas
        echo 'Correo electrónico o contraseña incorrectos.';
        echo '<br><a href="login.html">Volver a intentarlo</a>';
    }

} catch (PDOException $e) {

    die('Error al iniciar sesión: ' . htmlspecialchars($e->getMessage()));

}

?>
