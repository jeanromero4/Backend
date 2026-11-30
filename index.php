
<?php
// Iniciar la sesión
session_start();

// Cargar las funciones de los artículos
require_once 'Article.php';

// Comprobar si hay un usuario conectado
$usuarioLogado = isset($_SESSION['usuario_id']);
$usuarioId = $usuarioLogado ? (int) $_SESSION['usuario_id'] : 0;

// Recoger los datos de búsqueda y paginación
$dni = $_GET['dni'] ?? '';
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));
$porPagina = 5;

// Contar los artículos
$total = comptarArticles($dni);
$totalPagines = (int) ceil($total / $porPagina);

// Si la página no existe, volver a la página 1
if ($pagina > $totalPagines && $totalPagines > 0) {
    $pagina = 1;
}

// Calcular el desplazamiento
$offset = ($pagina - 1) * $porPagina;

// Obtener los artículos
$articles = obtenirArticlesPaginats($porPagina, $offset, $dni);
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestió d'articles</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="login" style="position: absolute; top: 10px; right: 20px;">

        <?php if ($usuarioLogado): ?>

            <p>
                Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            </p>

            <a href="logout.php">Tancar sessió</a>

        <?php else: ?>

            <a href="login.html" title="Iniciar sesión">
                <img src="log.png" alt="Iniciar sesión" width="45" height="45">
            </a>

            <p><a href="registre.php">Crear una cuenta</a></p>

        <?php endif; ?>

    </div>

    <h1>Gestió d'articles</h1>

    <?php if ($usuarioLogado): ?>

        <h2>Inserir article</h2>

        <form action="Article.php" method="POST">

            DNI:
            <input type="text" name="dni" required>

            <br><br>

            Títol:
            <input type="text" name="titol" required>

            <br><br>

            Cos:<br>
            <textarea name="cos" rows="5" cols="50" required></textarea>

            <br><br>

            <button type="submit" name="insertar">Inserir</button>

        </form>

    <?php else: ?>

        <p>Inicia sesión para poder publicar tus propios artículos.</p>

    <?php endif; ?>

    <hr>

    <h2>Cercar article per DNI</h2>

    <form action="index.php" method="GET">

        DNI:
        <input type="text" name="dni"
            value="<?= htmlspecialchars($dni) ?>" required>

        <button type="submit">Cercar</button>

    </form>

    <?php if ($dni !== ''): ?>
        <p><a href="index.php">Mostrar tots els articles</a></p>
    <?php endif; ?>

    <hr>

    <h2>Articles</h2>

    <?php if (!empty($articles)): ?>

        <div class="articles-container">

            <?php foreach ($articles as $a): ?>

                <?php
                // Comprobar si el artículo pertenece al usuario conectado
                $esPropietario = $usuarioLogado
                    && isset($a['user_id'])
                    && (int) $a['user_id'] === $usuarioId;
                ?>

                <div class="article">

                    <h3><?= htmlspecialchars($a['titol']) ?></h3>

                    <div class="article-cos">
                        <?= htmlspecialchars($a['cos']) ?>
                    </div>

                    <?php if ($esPropietario): ?>

                        <hr>

                        <details>

                            <summary>Modificar article</summary>

                            <form action="Article.php" method="POST" class="editor">

                                <input type="hidden" name="id"
                                    value="<?= (int) $a['id'] ?>">

                                DNI:
                                <input type="text" name="dni"
                                    value="<?= htmlspecialchars($a['dni']) ?>" required>

                                <br><br>

                                Títol:
                                <input type="text" name="titol"
                                    value="<?= htmlspecialchars($a['titol']) ?>" required>

                                <br><br>

                                Cos:<br>
                                <textarea name="cos" rows="4" cols="50" required><?= htmlspecialchars($a['cos']) ?></textarea>

                                <br><br>

                                <button type="submit" name="modificar">
                                    Guardar canvis
                                </button>

                            </form>

                        </details>

                        <br>

                        <form action="Article.php" method="POST"
                            onsubmit="return confirm('Segur que vols esborrar aquest article?')">

                            <input type="hidden" name="id"
                                value="<?= (int) $a['id'] ?>">

                            <button type="submit" name="esborrar">
                                Esborrar
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if ($totalPagines > 1): ?>

            <nav class="paginacio">

                <?php if ($pagina > 1): ?>

                    <a href="?pagina=1&dni=<?= urlencode($dni) ?>">&lt;&lt;</a>
                    <a href="?pagina=<?= $pagina - 1 ?>&dni=<?= urlencode($dni) ?>">&lt;</a>

                <?php else: ?>

                    <span class="desactivada">&lt;&lt;</span>
                    <span class="desactivada">&lt;</span>

                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPagines; $i++): ?>

                    <?php if ($i == $pagina): ?>

                        <span class="activa"><?= $i ?></span>

                    <?php else: ?>

                        <a href="?pagina=<?= $i ?>&dni=<?= urlencode($dni) ?>">
                            <?= $i ?>
                        </a>

                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($pagina < $totalPagines): ?>

                    <a href="?pagina=<?= $pagina + 1 ?>&dni=<?= urlencode($dni) ?>">&gt;</a>
                    <a href="?pagina=<?= $totalPagines ?>&dni=<?= urlencode($dni) ?>">&gt;&gt;</a>

                <?php else: ?>

                    <span class="desactivada">&gt;</span>
                    <span class="desactivada">&gt;&gt;</span>

                <?php endif; ?>

            </nav>

        <?php endif; ?>

    <?php else: ?>

        <?php if ($dni !== ''): ?>

            <p>No s'han trobat articles amb aquest DNI.</p>

        <?php else: ?>

            <p>No hi ha articles per mostrar.</p>

        <?php endif; ?>

    <?php endif; ?>

</body>
</html>
