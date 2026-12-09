<?php use App\Core\Vista;
/* Archivo: app/Views/home/inicio.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B
   Descripcion: Menu principal con tarjetas por rol; cada tarjeta enlaza a su ruta cuando el modulo esta
   habilitado; en caso contrario muestra la etiqueta Proximamente. */
$menu = [
  ['Agenda',      '/agenda',     ['administrador', 'recepcionista', 'odontologo'], true],
  ['Pacientes',   '/pacientes',  ['administrador', 'recepcionista'],              true],
  ['Odontólogos', '/odontologos',['administrador'],                                true],
  ['Citas',       '/citas',      ['administrador', 'recepcionista'],              true],
  ['Usuarios',    '/usuarios',   ['administrador'],                                true],
]; ?>
<h1 class="h4 mb-3">Menú principal</h1>
<div class="row g-3">
  <?php foreach ($menu as [$titulo, $ruta, $roles, $habilitado]): ?>
    <?php if (in_array($usuario['rol'], $roles, true)): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
          <h2 class="h5"><?= Vista::e($titulo) ?></h2>
          <?php if ($habilitado): ?>
            <a href="<?= Vista::e($ruta) ?>" class="btn btn-primary">Abrir</a>
          <?php else: ?>
            <span class="badge text-bg-secondary">Próximamente</span>
          <?php endif; ?>
        </div></div>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
