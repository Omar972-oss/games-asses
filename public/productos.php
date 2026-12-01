<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$busqueda = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$productos = [];
$errorServicio = null;

try {
    $dao = new ProductoDAO(conectar());
    $productos = $busqueda !== ''
        ? $dao->buscarPorNombre($busqueda)
        : $dao->obtenerTodos();
} catch (AccesoDatosExcepcion | RuntimeException $e) {
    $errorServicio = 'El catálogo no está disponible en este momento.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - GameZone</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <h1>Catálogo de productos</h1>

        <form method="get" action="productos.php" class="buscador-catalogo">
            <label for="q">Buscar por nombre</label>
            <input
                type="text"
                id="q"
                name="q"
                value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Ej. God of War..."
            >
            <button type="submit">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="productos.php">Limpiar</a>
            <?php endif; ?>
        </form>

        <?php if ($errorServicio !== null): ?>
            <?= renderizarAviso('Servicio no disponible', $errorServicio, 'error') ?>
        <?php elseif (count($productos) === 0): ?>
            <?= renderizarAviso(
                'Sin resultados',
                $busqueda !== ''
                    ? "No encontramos productos con el nombre \"{$busqueda}\"."
                    : 'No hay productos registrados en el catálogo.',
                'aviso'
            ) ?>
        <?php else: ?>
            <section class="grid-productos">
                <?php foreach ($productos as $producto): ?>
                    <?php
                    $id = (int) ($producto['id'] ?? 0);
                    $nombre = (string) ($producto['nombre'] ?? 'Sin nombre');
                    $precio = (float) ($producto['precio'] ?? 0);
                    $stock = (int) ($producto['stock'] ?? 0);
                    $categoria = (string) ($producto['categoria_nombre'] ?? $producto['genero'] ?? '');
                    ?>
                    <article class="tarjeta-producto">
                        <h2><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h2>
                        <?php if ($categoria !== ''): ?>
                            <p class="categoria"><?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <p class="precio">$<?= number_format($precio, 2) ?></p>
                        <p class="stock"><?= $stock > 0 ? "Disponible ({$stock} pzas)" : 'Agotado' ?></p>
                        <a href="producto-detalle.php?id=<?= $id ?>">Ver detalle</a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>