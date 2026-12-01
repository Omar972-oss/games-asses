## Bitácora — U3S08

1. **¿Qué problema de repetición en `datos.json` resolvió tener una tabla `categorias` y qué problema podría ocurrir si alguien borra una categoría?**  
   Tener `categorias` separada evita repetir el mismo texto de categoría en cada videojuego y facilita corregir o renombrar una categoría en un solo lugar. Si alguien intentara borrar una categoría que ya está referenciada por productos, la llave foránea puede bloquear el borrado o dejar productos huérfanos/sin categoría si no se controla bien.

2. **¿Cuál de los 5 errores del laboratorio de integridad te sorprendió más y qué regla de tu esquema lo provocó?**  
   El error al borrar o insertar con una relación inválida (como `1452` o `1451`) muestra de forma muy práctica cómo la base protege la coherencia entre tablas[cite: 1]. Lo provocó la restricción de llave foránea (`FOREIGN KEY`) entre `productos.categoria_id` y `categorias.id` (además de reglas como `UNIQUE` o `NOT NULL` en los otros casos)[cite: 1, 2].

3. **¿Qué cambió y qué se mantuvo igual al pasar de archivo a tablas, y por qué importa conservar el mismo conjunto de campos?**  
   Cambió el origen de los datos (de leer `datos.json` a consultar MariaDB con PDO e `INNER JOIN`), mientras que se mantuvo igual la estructura esperada por el modelo y las tarjetas de la vista[cite: 1]. Conservar el mismo conjunto de campos evita romper la aplicación o cambiar las vistas cada vez que cambia dónde se guardan los datos[cite: 1].