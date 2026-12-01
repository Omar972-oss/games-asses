<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$productos = [];
$errorInicio = null;

try {
    $dao = new ProductoDAO(conectar());
    $productos = $dao->obtenerTodos();
} catch (AccesoDatosExcepcion | RuntimeException) {
    $errorInicio = 'El catálogo no está disponible en este momento.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <h1>GameZone</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="productos.php">Catálogo</a>
        </nav>
    </header>

    <main class="contenedor">
        <section class="destacados">
            <h2>Productos disponibles</h2>

            <?php if ($errorInicio !== null): ?>
                <?= renderizarAviso('Servicio no disponible', $errorInicio, 'error') ?>
            <?php elseif (empty($productos)): ?>
                <?= renderizarAviso('Sin productos', 'No hay productos disponibles por el momento.', 'aviso') ?>
            <?php else: ?>
                <div class="grid-productos">
                    <?php foreach ($productos as $producto): ?>
                        <?php
                        $id = (int) ($producto['id'] ?? 0);
                        $nombre = (string) ($producto['nombre'] ?? 'Sin nombre');
                        $precio = (float) ($producto['precio'] ?? 0);
                        $stock = (int) ($producto['stock'] ?? 0);
                        ?>
                        <article class="tarjeta-producto">
                            <h3><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="precio">$<?= number_format($precio, 2) ?></p>
                            <p class="stock"><?= $stock > 0 ? "Disponible ({$stock} pzas)" : 'Agotado' ?></p>
                            <a href="producto-detalle.php?id=<?= $id ?>">Ver detalle</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>