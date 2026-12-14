<?php

declare(strict_types=1);

class Refaccion
{
    private int $id;
    private string $nombre;
    private string $sistema;
    private string $descripcion;
    private float $precio;
    private int $existencias;

    public function __construct(
        int $id,
        string $nombre,
        string $sistema,
        string $descripcion,
        float $precio,
        int $existencias
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->sistema = $sistema;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->existencias = $existencias;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getSistema(): string
    {
        return $this->sistema;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getExistencias(): int
    {
        return $this->existencias;
    }

    public function estaAgotada(): bool
    {
        return $this->existencias <= 0;
    }
}