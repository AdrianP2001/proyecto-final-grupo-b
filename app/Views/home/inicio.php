<?php use App\Core\Vista;
$menu = [
  ['Agenda',      '/agenda',     ['administrador','recepcionista','odontologo']],
  ['Pacientes',   '/pacientes',  ['administrador','recepcionista']],
  ['Odontólogos', '/odontologos',['administrador']],
  ['Usuarios',    '/usuarios',   ['administrador']],
]; ?>
<h1 class="h4 mb-3">Menú principal</h1>
<div class="row g-3">
  <?php foreach ($menu as [$titulo, $ruta, $roles]): ?>
    <?php if (in_array($usuario['rol'], $roles, true)): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
          <h2 class="h5"><?= Vista::e($titulo) ?></h2>
          <a href="<?= Vista::e($ruta) ?>"class="btn btn-primary">Abrir</a>
        </div></div>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
