<?php use App\Core\Vista; use App\Core\Csrf;  /* Archivo: app/Views/layout/base.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software) | Descripcion: Plantilla maestra: barra de navegacion con usuario y rol, boton de cerrar sesion, avisos flash y zona para el contenido de cada vista. */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Citas Odontológicas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/">Citas Odontológicas</a>
    <?php if ($usuario): ?>
      <div class="d-flex align-items-center gap-3 text-white">
        <span><?= Vista::e($usuario['nombre']) ?> · <?= Vista::e($usuario['rol']) ?></span>
        <form method="post" action="/logout" class="m-0">
          <?= Csrf::campo() ?>
          <button class="btn btn-outline-light btn-sm">Cerrar sesión</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container py-4">
  <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= Vista::e($flash['tipo']) ?>"><?= Vista::e($flash['mensaje']) ?></div>
  <?php endif; ?>
  <?= $contenido ?>
</main>
</body>
</html>
