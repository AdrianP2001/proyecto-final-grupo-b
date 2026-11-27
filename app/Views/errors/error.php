<?php use App\Core\Vista; ?>
<div class="alert alert-<?= $codigo >= 500 ? 'danger' : 'warning' ?>">
  <h1 class="h5">Error <?= (int) $codigo ?></h1>
  <p class="mb-2"><?= Vista::e($mensaje) ?></p>
  <?php if (!empty($errores)): ?>
    <ul class="mb-2"><?php foreach ($errores as $campo => $m): ?><li><?= Vista::e($m) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <a href="/" class="btn btn-sm btn-outline-dark">Volver al inicio</a>
</div>
