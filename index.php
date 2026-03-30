<?php
$archivo = 'comentarios.txt';

// Guardar comentario si se envio el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    if ($nombre != '' && $comentario != '') {
        $nombre = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
        $comentario = htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8');
        file_put_contents($archivo, $nombre . '||' . $comentario . "\n", FILE_APPEND | LOCK_EX);
    }

    header('Location: index.php');
    exit;
}

// Leer comentarios guardados
$comentarios = [];
if (file_exists($archivo)) {
    $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        $partes = explode('||', $linea, 2);
        if (count($partes) == 2) {
            $comentarios[] = ['nombre' => $partes[0], 'comentario' => $partes[1]];
        }
    }
}
$total = count($comentarios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deja tu comentario</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <nav>
        <ul id="menu">
            <li><a href="#" class="activo">Inicio</a></li>
            <li><a href="#">Tiendas</a></li>
            <li><a href="#">Categorías</a></li>
            <li><a href="#">Ofertas</a></li>
            <li><a href="#">Contactos</a></li>
        </ul>
    </nav>

    <div id="contenido">
        <h1>Su opinión es importante</h1>

        <form id="formComentario" action="index.php" method="POST">
            <label for="nombre">Su nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Su nombre">

            <label for="comentario">Comentario</label>
            <textarea id="comentario" name="comentario" rows="5" placeholder="Escriba su comentario..."></textarea>

            <button type="submit">Enviar</button>
        </form>

        <p id="contador"><?php echo $total; ?> comentario<?php echo $total != 1 ? 's' : ''; ?></p>

        <h2>Comentarios recibidos</h2>

        <?php if ($total == 0): ?>
            <p class="vacio">No hay comentarios todavía.</p>
        <?php endif; ?>

        <?php foreach ($comentarios as $c): ?>
            <div class="comentario">
                <p><b>Nombre:</b> <?php echo $c['nombre']; ?></p>
                <p><b>Comentario:</b> <?php echo $c['comentario']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <footer>
        <p>Proyecto Grupal - Deja tu comentario © 2026</p>
    </footer>

    <script src="js/validacion.js"></script>
</body>
</html>
