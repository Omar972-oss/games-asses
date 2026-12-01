<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/modelos/Producto.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$consulta = 'SELECT p.id,
                    p.nombre,
                    c.nombre AS categoria,
                    c.nombre AS genero,
                    p.desarrolladora,
                    p.plataforma,
                    p.precio,
                    p.descripcion,
                    p.stock,
                    p.imagen
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             ORDER BY p.id';

$registros = conectar()->query($consulta)->fetchAll();
$productos = array_map(fn (array $registro) => Producto::desdeArreglo($registro), $registros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo BD — GameZone</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>GameZone</h1>
        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="productos.php">Catálogo JSON</a>
            <a href="productos-bd.php">Catálogo BD</a>
            <a href="contacto.php">Contacto</a>
        </nav>
    </header>

    <main>
        <h2>Catálogo desde base de datos</h2>
        <section class="tarjetas-productos">
            <?php foreach ($productos as $producto): ?>
                <?php mostrarTarjetaProducto($producto, 3); ?>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>