<?php

declare(strict_types=1);

require_once __DIR__ . '/AccesoDatosExcepcion.php';

class ProductoDAO
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodos(): array
    {
        try {
            $sql = 'SELECT p.id, p.categoria_id, p.nombre, p.desarrolladora, p.plataforma,
                           p.precio, p.descripcion, p.stock, p.imagen,
                           c.nombre AS categoria_nombre, c.nombre AS genero
                    FROM productos p
                    INNER JOIN categorias c ON c.id = p.categoria_id
                    ORDER BY p.id ASC';

            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new AccesoDatosExcepcion(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function buscarPorId(int $id): array
    {
        try {
            $sql = 'SELECT p.id, p.categoria_id, p.nombre, p.desarrolladora, p.plataforma,
                           p.precio, p.descripcion, p.stock, p.imagen,
                           c.nombre AS categoria_nombre, c.nombre AS genero
                    FROM productos p
                    INNER JOIN categorias c ON c.id = p.categoria_id
                    WHERE p.id = :id
                    LIMIT 1';

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($producto === false) {
                throw new OutOfBoundsException("No existe un producto con el ID {$id}.");
            }

            return $producto;
        } catch (OutOfBoundsException $e) {
            throw $e;
        } catch (PDOException $e) {
            throw new AccesoDatosExcepcion(
                'Error al buscar producto por ID: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function buscarPorNombre(string $termino): array
    {
        try {
            $busqueda = '%' . trim($termino) . '%';
            $sql = 'SELECT p.id, p.categoria_id, p.nombre, p.desarrolladora, p.plataforma,
                           p.precio, p.descripcion, p.stock, p.imagen,
                           c.nombre AS categoria_nombre, c.nombre AS genero
                    FROM productos p
                    INNER JOIN categorias c ON c.id = p.categoria_id
                    WHERE p.nombre LIKE :termino
                    ORDER BY p.id ASC';

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':termino' => $busqueda]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new AccesoDatosExcepcion(
                'Error al buscar productos por nombre: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}