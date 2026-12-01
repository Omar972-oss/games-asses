<?php

declare(strict_types=1);

require_once __DIR__ . '/../modelos/Producto.php';

function mostrarTarjetaProducto(Producto $producto, int $nivelEncabezado = 2): void
{
    $etiqueta = in_array($nivelEncabezado, [2, 3, 4], true) ? "h{$nivelEncabezado}" : 'h2';
    $id = (int) $producto->obtenerId();
    $nombre = htmlspecialchars($producto->obtenerNombre(), ENT_QUOTES, 'UTF-8');
    $categoria = htmlspecialchars($producto->obtenerCategoria()->obtenerNombre(), ENT_QUOTES, 'UTF-8');
    $plataforma = htmlspecialchars($producto->obtenerPlataforma(), ENT_QUOTES, 'UTF-8');
    $precio = htmlspecialchars($producto->obtenerPrecioFormateado(), ENT_QUOTES, 'UTF-8');
    $disponible = $producto->estaDisponible();
    ?>
    <article class="tarjeta-producto">
        <<?= $etiqueta ?>><?= $nombre ?></<?= $etiqueta ?>>
        <p><strong>Categoría:</strong> <?= $categoria ?></p>
        <p><strong>Plataforma:</strong> <?= $plataforma ?></p>
        <p><strong>Precio:</strong> <?= $precio ?></p>
        <p>
            <strong>Estado:</strong>
            <?= $disponible ? 'Disponible' : 'Agotado' ?>
        </p>
        <a href="producto-detalle.php?id=<?= $id ?>">Ver ficha</a>
    </article>
    <?php
}


if (!function_exists('renderizarAviso')) {
    function renderizarAviso(string $titulo, string $mensaje, string $tipo = 'aviso'): string
    {
        $claseTipo = match ($tipo) {
            'error' => 'aviso-error',
            'exito' => 'aviso-exito',
            default => 'aviso-info',
        };

        $tituloEscapado = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
        $mensajeEscapado = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<section class="aviso-sistema {$claseTipo}" role="status">
    <h2>{$tituloEscapado}</h2>
    <p>{$mensajeEscapado}</p>
</section>
HTML;
    }
}

if (!function_exists('renderizarAvisoNavegacion')) {
    function renderizarAvisoNavegacion(string $mensaje, string $enlaceTexto = 'Volver al catálogo', string $enlaceUrl = 'productos.php'): string
    {
        $mensajeEscapado = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');
        $textoEscapado = htmlspecialchars($enlaceTexto, ENT_QUOTES, 'UTF-8');
        $urlEscapada = htmlspecialchars($enlaceUrl, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<section class="aviso-sistema aviso-error" role="alert">
    <h2>Aviso</h2>
    <p>{$mensajeEscapado}</p>
    <p><a class="aviso-enlace" href="{$urlEscapada}">{$textoEscapado}</a></p>
</section>
HTML;
    }
}