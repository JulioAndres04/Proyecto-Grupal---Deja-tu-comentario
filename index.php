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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <!-- Navbar con Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <ul class="navbar-nav">
                <li class="nav-item"><a href="#" class="nav-link active bg-danger rounded">Inicio</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Tiendas</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Categorías</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Ofertas</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Contactos</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mt-4" style="max-width: 700px;">
        <h1 class="text-center mb-4">Su opinión es importante</h1>

        <form id="formComentario" action="index.php" method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label fw-bold">Su nombre</label>
                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Su nombre">
            </div>

            <div class="mb-3">
                <label for="comentario" class="form-label fw-bold">Comentario</label>
                <textarea id="comentario" name="comentario" class="form-control" rows="5" placeholder="Escriba su comentario..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>

        <span class="badge bg-info text-dark mt-4 d-inline-block fs-6"><?php echo $total; ?> comentario<?php echo $total != 1 ? 's' : ''; ?></span>

        <h2 class="mt-4 pb-2 border-bottom">Comentarios recibidos</h2>

        <?php if ($total == 0): ?>
            <p class="text-muted fst-italic mt-2">No hay comentarios todavía.</p>
        <?php endif; ?>

        <?php foreach ($comentarios as $c): ?>
            <div class="comentario p-3 mb-2 rounded">
                <p class="mb-1"><b>Nombre:</b> <?php echo $c['nombre']; ?></p>
                <p class="mb-0"><b>Comentario:</b> <?php echo $c['comentario']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <footer class="bg-dark text-secondary text-center py-3 mt-5">
        <p class="mb-0">Proyecto Grupal - Deja tu comentario &copy; 2026</p>
    </footer>

    <script src="js/validacion.js"></script>
</body>
</html>
