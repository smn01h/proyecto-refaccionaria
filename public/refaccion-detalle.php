<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioRefacciones.php';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$idParam = $_GET['id'] ?? '';
$id = filter_var($idParam, FILTER_VALIDATE_INT);

$repositorio = new RepositorioRefacciones();
$refaccion = ($id !== false && $id > 0) ? $repositorio->buscarPorId($id) : null;

if ($refaccion === null) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $refaccion !== null ? escapar($refaccion->getNombre()) : 'Refacción no encontrada' ?></title>
  <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
  <header>
    <h1>Detalle de Refacción</h1>
    <nav aria-label="Navegación de detalle">
      <a href="refacciones.php">Volver al listado</a>
    </nav>
  </header>

  <main>
    <?php if ($refaccion === null): ?>
      <article class="detalle-item">
        <h2>Refacción no encontrada (404)</h2>
        <p>El identificador solicitado no existe o no es válido.</p>
        <a href="refacciones.php">Volver al listado</a>
      </article>
    <?php else: ?>
      <article class="detalle-item">
        <h2><?= escapar($refaccion->getNombre()) ?></h2>
        <p><strong>ID:</strong> <?= escapar((string) $refaccion->getId()) ?></p>
        <p><strong>Sistema:</strong> <?= escapar($refaccion->getSistema()) ?></p>
        <p><strong>Descripción:</strong> <?= escapar($refaccion->getDescripcion()) ?></p>
        <p><strong>Precio:</strong> $<?= escapar(number_format($refaccion->getPrecio(), 2)) ?></p>
        <?php if ($refaccion->estaAgotada()): ?>
          <p class="estado-agotado"><strong>Estado:</strong> Agotado</p>
        <?php else: ?>
          <p><strong>Existencias:</strong> <?= escapar((string) $refaccion->getExistencias()) ?></p>
        <?php endif; ?>
        <a href="refacciones.php">Volver al listado</a>
      </article>
    <?php endif; ?>
  </main>

  <footer>
    <p>Catálogo de refacciones</p>
  </footer>
</body>
</html>