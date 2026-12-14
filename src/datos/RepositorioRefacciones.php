<?php

declare(strict_types=1);

require_once __DIR__ . '/../modelos/Refaccion.php';

class RepositorioRefacciones
{
    private string $rutaArchivo;

    public function __construct(?string $rutaArchivo = null)
    {
        $this->rutaArchivo = $rutaArchivo ?? __DIR__ . '/../../datos/datos.json';
    }

    /**
     * @return Refaccion[]
     */
    public function obtenerTodas(): array
    {
        if (!is_file($this->rutaArchivo)) {
            throw new RuntimeException('No se encontró el archivo JSON de refacciones.');
        }

        $contenido = file_get_contents($this->rutaArchivo);
        if ($contenido === false) {
            throw new RuntimeException('No se pudo leer el archivo JSON de refacciones.');
        }

        $datos = json_decode($contenido, true);
        if (!is_array($datos)) {
            throw new RuntimeException('El contenido de datos.json no es un arreglo JSON válido.');
        }

        $refacciones = [];
        foreach ($datos as $item) {
            $refacciones[] = new Refaccion(
                (int) $item['id'],
                (string) $item['nombre'],
                (string) $item['sistema'],
                (string) $item['descripcion'],
                (float) $item['precio'],
                (int) $item['existencias']
            );
        }

        return $refacciones;
    }

    public function buscarPorId(int $id): ?Refaccion
    {
        foreach ($this->obtenerTodas() as $refaccion) {
            if ($refaccion->getId() === $id) {
                return $refaccion;
            }
        }

        return null;
    }
}