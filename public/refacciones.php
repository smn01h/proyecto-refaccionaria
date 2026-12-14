<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/modelos/Refaccion.php';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

class RepositorioRefacciones
{
    private string $rutaArchivo;

    public function __construct(?string $rutaArchivo = null)
    {
        $this->rutaArchivo = $rutaArchivo ?? __DIR__ . '/../datos/datos.json';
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

    public function buscarPorId(int $id): Refaccion
    {
        foreach ($this->obtenerTodos() as $refaccion) {
            if ($refaccion->getId() === $id) {
                return $refaccion;
            }
        }

        throw new RuntimeException("No existe una refacción con el id {$id}.");
    }
}

$repositorio = new RepositorioRefacciones();
$refacciones = $repositorio->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo de Refacciones</title>
  <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
  <header>
    <h1>Catálogo de Refacciones</h1>
    <nav aria-label="Navegación principal">
      <a href="index.html">Inicio</a>
    </nav>
  </header>

  <main>
    <div class="grid-catalogo">
      <?php foreach ($refacciones as $refaccion): ?>
        <article class="tarjeta">
          <h2><?= escapar($refaccion->getNombre()) ?></h2>
          <p><strong>Sistema:</strong> <?= escapar($refaccion->getSistema()) ?></p>
          <p><?= escapar($refaccion->getDescripcion()) ?></p>
          <p><strong>Precio:</strong> $<?= escapar(number_format($refaccion->getPrecio(), 2)) ?></p>
          <?php if ($refaccion->estaAgotada()): ?>
            <p class="estado-agotado"><strong>Estado:</strong> Agotado</p>
          <?php else: ?>
            <p><strong>Existencias:</strong> <?= escapar((string) $refaccion->getExistencias()) ?></p>
          <?php endif; ?>
          <a href="refaccion-detalle.php?id=<?= escapar((string) $refaccion->getId()) ?>">Ver detalle</a>
        </article>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
EOF