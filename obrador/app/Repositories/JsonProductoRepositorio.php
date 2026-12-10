<?php

namespace App\Repositories;

use App\Models\Producto;

/**
 * Repositorio de productos que guarda los datos en storage/app/productos.json.
 *
 * Si el archivo no existe se crea con los 8 productos iniciales del RA4.
 * Cada operación lee y escribe el archivo completo: es suficiente para este
 * proyecto, pero no soporta bien accesos simultáneos (ver documento).
 */
class JsonProductoRepositorio implements ProductoRepositorio
{
    /** Datos con los que nace el catálogo (los de data.php del RA4). */
    private const INICIALES = [
        ['id' => 1, 'nombre' => 'Mantecados de canela',            'categoria' => 'Mantecado',  'precio' => 4.50,  'stock' => 12, 'peso_g' => 300],
        ['id' => 2, 'nombre' => 'Mantecados de limón',             'categoria' => 'Mantecado',  'precio' => 4.50,  'stock' => 9,  'peso_g' => 300],
        ['id' => 3, 'nombre' => 'Hojaldrinas de cabello de ángel', 'categoria' => 'Hojaldrina', 'precio' => 3.90,  'stock' => 6,  'peso_g' => 250],
        ['id' => 4, 'nombre' => 'Polvorones de almendra',          'categoria' => 'Polvorón',   'precio' => 5.20,  'stock' => 0,  'peso_g' => 350],
        ['id' => 5, 'nombre' => 'Bombones de chocolate negro',     'categoria' => 'Bombón',     'precio' => 8.50,  'stock' => 5,  'peso_g' => 200],
        ['id' => 6, 'nombre' => 'Bombones con licor',              'categoria' => 'Bombón',     'precio' => 11.90, 'stock' => 2,  'peso_g' => 200],
        ['id' => 7, 'nombre' => 'Turrón de Jijona',                'categoria' => 'Turrón',     'precio' => 6.90,  'stock' => 10, 'peso_g' => 250],
        ['id' => 8, 'nombre' => 'Roscos de vino',                  'categoria' => 'Rosco',      'precio' => 3.50,  'stock' => 15, 'peso_g' => 400],
    ];

    /** Ruta del archivo JSON. */
    private string $ruta;

    /**
     * @param  string|null  $ruta  Archivo de datos; por defecto storage/app/productos.json.
     *                             Las pruebas pasan un archivo temporal.
     */
    public function __construct(?string $ruta = null)
    {
        $this->ruta = $ruta ?? storage_path('app/productos.json');
    }

    /**
     * Lee las filas del archivo, creándolo con los datos iniciales si no existe.
     *
     * @return array<int, array<string, mixed>>
     */
    private function cargar(): array
    {
        if (! file_exists($this->ruta)) {
            $this->guardar(self::INICIALES);
        }

        return json_decode(file_get_contents($this->ruta), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * Escribe las filas en el archivo (con bloqueo para evitar escrituras a medias).
     *
     * @param  array<int, array<string, mixed>>  $filas
     */
    private function guardar(array $filas): void
    {
        file_put_contents(
            $this->ruta,
            json_encode(array_values($filas), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            LOCK_EX
        );
    }

    /**
     * @return array<int, Producto>
     */
    public function todos(): array
    {
        return array_map(fn (array $fila) => Producto::desdeArray($fila), $this->cargar());
    }

    /**
     * @param  int  $id  Identificador del producto.
     */
    public function buscar(int $id): ?Producto
    {
        foreach ($this->todos() as $producto) {
            if ($producto->id === $id) {
                return $producto;
            }
        }

        return null;
    }

    /**
     * @return array<int, Producto>
     */
    public function agotados(): array
    {
        return array_values(array_filter(
            $this->todos(),
            fn (Producto $producto) => $producto->estaAgotado()
        ));
    }

    /**
     * Crea un producto nuevo con id = mayor id existente + 1.
     *
     * @param  array<string, mixed>  $datos  nombre, categoria, precio, stock y peso_g.
     */
    public function crear(array $datos): Producto
    {
        $filas = $this->cargar();
        // max() falla con un array vacío: si se borraron todos, el primer id es 1.
        $id = $filas === [] ? 1 : max(array_column($filas, 'id')) + 1;

        $fila = [
            'id' => $id,
            'nombre' => $datos['nombre'],
            'categoria' => $datos['categoria'],
            'precio' => (float) $datos['precio'],
            'stock' => (int) $datos['stock'],
            'peso_g' => (int) $datos['peso_g'],
        ];

        $filas[] = $fila;
        $this->guardar($filas);

        return Producto::desdeArray($fila);
    }

    /**
     * Cambia solo la fila del id indicado; el resto queda igual.
     *
     * @param  int  $id  Identificador del producto.
     * @param  array<string, mixed>  $datos  Campos a modificar (los desconocidos se ignoran).
     */
    public function actualizar(int $id, array $datos): void
    {
        $permitidos = ['nombre', 'categoria', 'precio', 'stock', 'peso_g'];
        $cambios = array_intersect_key($datos, array_flip($permitidos));

        $filas = array_map(
            fn (array $fila) => (int) $fila['id'] === $id ? array_merge($fila, $cambios) : $fila,
            $this->cargar()
        );

        $this->guardar($filas);
    }

    /**
     * @param  int  $id  Identificador del producto.
     */
    public function eliminar(int $id): void
    {
        $filas = array_filter($this->cargar(), fn (array $fila) => (int) $fila['id'] !== $id);

        $this->guardar($filas);
    }
}
