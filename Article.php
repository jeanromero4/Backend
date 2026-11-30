
<?php

// Iniciar la sesión si todavía no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'database.php';


// INSERTAR ARTICLE
function insertarArticle($dni, $titol, $cos, $usuarioId)
{
    global $pdo;

    $sql = "INSERT INTO articles (dni, titol, cos, user_id)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$dni, $titol, $cos, $usuarioId]);
}


// MOSTRAR TOTS ELS ARTICLES
function obtenirArticles()
{
    global $pdo;

    $sql = "SELECT id, dni, titol, cos, user_id
            FROM articles
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// CERCAR ARTICLES PER DNI
function obtenirArticlesPerDni($dni)
{
    global $pdo;

    $sql = "SELECT id, dni, titol, cos, user_id
            FROM articles
            WHERE dni = ?
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$dni]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// OBTENIR ARTICLES PAGINATS
function obtenirArticlesPaginats($limit, $offset, $dni = '')
{
    global $pdo;

    if ($dni !== '') {

        $sql = "SELECT id, dni, titol, cos, user_id
                FROM articles
                WHERE dni = ?
                ORDER BY id DESC
                LIMIT ? OFFSET ?";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, $dni, PDO::PARAM_STR);
        $stmt->bindValue(2, (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, (int) $offset, PDO::PARAM_INT);

    } else {

        $sql = "SELECT id, dni, titol, cos, user_id
                FROM articles
                ORDER BY id DESC
                LIMIT ? OFFSET ?";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int) $offset, PDO::PARAM_INT);
    }

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// COMPTAR EL TOTAL D'ARTICLES
function comptarArticles($dni = '')
{
    global $pdo;

    if ($dni !== '') {

        $sql = "SELECT COUNT(*) FROM articles WHERE dni = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$dni]);

    } else {

        $sql = "SELECT COUNT(*) FROM articles";
        $stmt = $pdo->query($sql);
    }

    return (int) $stmt->fetchColumn();
}


// MODIFICAR ARTICLE
// Solo puede modificarlo el usuario que lo ha creado
function modificarArticle($id, $dni, $titol, $cos, $usuarioId)
{
    global $pdo;

    $sql = "UPDATE articles
            SET dni = ?, titol = ?, cos = ?
            WHERE id = ? AND user_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $dni,
        $titol,
        $cos,
        $id,
        $usuarioId
    ]);

    return $stmt->rowCount();
}


// ESBORRAR ARTICLE
// Solo puede borrarlo el usuario que lo ha creado
function esborrarArticle($id, $usuarioId)
{
    global $pdo;

    $sql = "DELETE FROM articles
            WHERE id = ? AND user_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $usuarioId]);

    return $stmt->rowCount();
}


// GESTIONAR ELS FORMULARIS POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Comprobar que el usuario ha iniciado sesión
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.html');
        exit;
    }

    // Obtener el ID del usuario conectado
    $usuarioId = (int) $_SESSION['usuario_id'];

    try {

        if (isset($_POST['insertar'])) {

            // Recoger los datos del formulario
            $dni = trim($_POST['dni'] ?? '');
            $titol = trim($_POST['titol'] ?? '');
            $cos = trim($_POST['cos'] ?? '');

            // Comprobar que los campos no estén vacíos
            if ($dni === '' || $titol === '' || $cos === '') {
                die('Has de completar tots els camps.');
            }

            // Insertar el artículo asociado al usuario
            insertarArticle($dni, $titol, $cos, $usuarioId);

        } elseif (isset($_POST['modificar'])) {

            $id = (int) ($_POST['id'] ?? 0);
            $dni = trim($_POST['dni'] ?? '');
            $titol = trim($_POST['titol'] ?? '');
            $cos = trim($_POST['cos'] ?? '');

            if ($id <= 0 || $dni === '' || $titol === '' || $cos === '') {
                die('Les dades de l’article no són vàlides.');
            }

            // Solo modifica el artículo si pertenece al usuario
            modificarArticle($id, $dni, $titol, $cos, $usuarioId);

        } elseif (isset($_POST['esborrar'])) {

            $id = (int) ($_POST['id'] ?? 0);

            if ($id <= 0) {
                die('L’article no és vàlid.');
            }

            // Solo elimina el artículo si pertenece al usuario
            esborrarArticle($id, $usuarioId);
        }

    } catch (PDOException $e) {

        die("Error en executar l'operació: " .
            htmlspecialchars($e->getMessage()));
    }

    // Volver a la página principal
    header('Location: index.php');
    exit;
}

?>
