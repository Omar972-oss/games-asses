<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$idParam = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$producto = null;
$avisoError = null;

if ($idParam === null || $idParam === false || $idParam <= 0) {
    $avisoError = 'Producto no encontrado o identificador inválido.';
} else {
    try {
        $dao = new ProductoDAO(conectar());
        $producto = $dao->buscarPorId((int) $idParam);
    } catch (OutOfBoundsException) {
        $avisoError = 'Producto no encontrado.';
    } catch (AccesoDatosExcepcion | RuntimeException) {
        $avisoError = 'El catálogo no está disponible en este momento.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del producto - GameZone</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <?php if ($avisoError !== null || $producto === null): ?>
            <?= renderizarAvisoNavegacion($avisoError ?? 'Producto no encontrado.', 'Volver al catálogo', 'productos.php') ?>
        <?php else: ?>
            <?php
            $nombre = (string) ($producto['nombre'] ?? 'Producto');
            $descripcion = (string) ($producto['descripcion'] ?? '');
            $desarrolladora = (string) ($producto['desarrolladora'] ?? '');
            $plataforma = (string) ($producto['plataforma'] ?? '');
            $categoria = (string) ($producto['categoria_nombre'] ?? $producto['genero'] ?? '');
            $precio = (float) ($producto['precio'] ?? 0);
            $stock = (int) ($producto['stock'] ?? 0);
            ?>
            <h1><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if ($categoria !== ''): ?>
                <p><strong>Categoría:</strong> <?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($plataforma !== ''): ?>
                <p><strong>Plataforma:</strong> <?= htmlspecialchars($plataforma, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($desarrolladora !== ''): ?>
                <p><strong>Desarrolladora:</strong> <?= htmlspecialchars($desarrolladora, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <p><strong>Precio:</strong> $<?= number_format($precio, 2) ?></p>
            <p><strong>Disponibilidad:</strong> <?= $stock > 0 ? "{$stock} piezas disponibles" : 'Agotado' ?></p>
            <?php if ($descripcion !== ''): ?>
                <p><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <p><a href="productos.php">Volver al catálogo</a></p>
        <?php endif; ?>
    </main>
</body>
</html>