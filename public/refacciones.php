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
    public function obtenerTodos(): array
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
            if (!is_array($item)) {
                throw new RuntimeException('Cada elemento de datos.json debe ser un objeto.');
            }
            $refacciones[] = Refaccion::desdeArreglo($item);
        }

        return $refacciones;
    }

    public function buscarPorId(int $id): Refaccion
    {
        foreach ($this->obtenerTodos() as $refaccion) {
            if ($refaccion->obtenerId() === $id) {
                return $refaccion;
            }
        }

        throw new RuntimeException("No existe una refacción con el id {$id}.");
    }
}