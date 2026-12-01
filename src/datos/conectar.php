<?php

declare(strict_types=1);

require_once __DIR__ . '/AccesoDatosExcepcion.php';

function conectar(): PDO
{
    $rutaConfig = __DIR__ . '/../config/conexion.php';

    if (!file_exists($rutaConfig)) {
        throw new RuntimeException('No se encontró el archivo de configuración src/config/conexion.php.');
    }

    $config = require $rutaConfig;

    if (!is_array($config)) {
        throw new RuntimeException('El archivo de configuración src/config/conexion.php no devolvió un arreglo válido.');
    }

    $host = $config['host'] ?? '127.0.0.1';
    $puerto = $config['puerto'] ?? 3306;
    $base = $config['base'] ?? 'proyecto';
    $usuario = $config['usuario'] ?? 'app';
    $clave = $config['clave'] ?? 'app123';

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $puerto, $base);

    try {
        return new PDO($dsn, $usuario, $clave, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        throw new AccesoDatosExcepcion(
            'Error al conectar con la base de datos: ' . $e->getMessage(),
            (int) $e->getCode(),
            $e
        );
    }
}