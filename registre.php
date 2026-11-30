
<?php
session_start();
require_once 'database.php';

// Variables para guardar los errores y los datos del formulario
$errores = [];
$nombre = '';
$email = '';

// Comprobar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger los datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // 1. Comprobar que todos los campos estén completos
    if (
        $nombre === '' ||
        $email === '' ||
        $password === '' ||
        $password2 === ''
    ) {
        $errores[] = "Todos los campos son obligatorios.";
    }

    // 2. Comprobar que el correo tenga un formato válido
    if (
        $email !== '' &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // 3. Comprobar que las contraseñas coincidan
    if ($password !== $password2) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    // 4. Comprobar la fortaleza de la contraseña
    if (
        strlen($password) < 12 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^a-zA-Z0-9]/', $password)
    ) {
        $errores[] = "La contraseña debe tener al menos 12 caracteres, una mayúscula, una minúscula, un número y un símbolo.";
    }

    // 5. Comprobar si el correo ya existe en la base de datos
    if (empty($errores)) {

        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errores[] = "Este correo electrónico ya está registrado.";
        }
    }

    // 6. Si no hay errores, registrar al usuario
    if (empty($errores)) {

        // Encriptar la contraseña mediante un hash seguro
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Insertar el nuevo usuario en MySQL
        $sql = "INSERT INTO users (nombre, email, password)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nombre,
            $email,
            $passwordHash
        ]);

        // Redirigir al inicio de sesión
        header('Location: login.php?registro=correcto');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de usuario</title>

    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <div id="particles-js"></div>

    <div class="login-container">

        <h2>Crear una cuenta</h2>

        <!-- Mostrar los errores del registro -->
        <?php foreach ($errores as $error): ?>

            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endforeach; ?>

        <!-- Formulario de registro -->
        <form action="registre.php" method="POST">

            <label for="nombre">Nombre de usuario:</label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                placeholder="Introduce tu nombre"
                value="<?= htmlspecialchars($nombre) ?>"
                required
            >

            <label for="email">Correo electrónico:</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Introduce tu correo electrónico"
                value="<?= htmlspecialchars($email) ?>"
                required
            >

            <label for="password">Contraseña:</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Crea una contraseña"
                required
            >

            <label for="password2">Repetir contraseña:</label>

            <input
                type="password"
                id="password2"
                name="password2"
                placeholder="Repite la contraseña"
                required
            >

            <button type="submit">Registrarse</button>

        </form>

        <p>¿Ya tienes una cuenta?</p>

        <a href="login.php">Iniciar sesión</a>

        <p>
            <a href="index.php">Volver a la página principal</a>
        </p>

    </div>

</body>
</html>
