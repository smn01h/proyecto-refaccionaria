<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioRefacciones.php';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$repositorio = new RepositorioRefacciones();
$refacciones = $repositorio->obtenerTodas();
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
      <a href="refacciones.php">Inicio</a>
    </nav>
  </header>

  <main>
    <section class="grid-catalogo">
      <?php foreach ($refacciones as $refaccion): ?>
        <article class="tarjeta">
          <h2><?= escapar($refaccion->getNombre()) ?></h2>
          <p>Sistema: <?= escapar($refaccion->getSistema()) ?></p>
          <p><?= escapar($refaccion->getDescripcion()) ?></p>
          <p>Precio: $<?= escapar(number_format($refaccion->getPrecio(), 2)) ?></p>
          <?php if ($refaccion->estaAgotada()): ?>
            <p class="estado-agotado">Agotado</p>
          <?php else: ?>
            <p>Existencias: <?= escapar((string) $refaccion->getExistencias()) ?></p>
          <?php endif; ?>
          <a href="refaccion-detalle.php?id=<?= escapar((string) $refaccion->getId()) ?>">Ver detalle</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <footer>
    <p>Catálogo de refacciones · Evaluación extraordinaria</p>
  </footer>
</body>
</html>