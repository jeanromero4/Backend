
<?php

try {

    // Conectar con la base de datos PT04
    $pdo = new PDO(
        'mysql:host=localhost;dbname=pt_04_jean_romero;charset=utf8mb4',
        'root',
        ''
    );

    // Configurar los errores de conexión
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    die("Error de connexió: " . htmlspecialchars($e->getMessage()));

}

?>
