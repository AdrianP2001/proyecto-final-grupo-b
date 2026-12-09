<!-- Archivo: app/Views/pacientes/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf; ?>
<h1 class="h4 mb-3">Gestión de pacientes</h1>

<div class="row g-2 mb-3">
  <div class="col-md-6">
    <form method="get" action="/pacientes" class="row g-2">
      <div class="col-sm-8">
        <input type="text" name="q" class="form-control" placeholder="Buscar por cédula, nombres, apellidos o teléfono"
               value="<?= Vista::e($buscar) ?>">
      </div>
      <div class="col-sm-4">
        <button class="btn btn-outline-primary w-100">Buscar</button>
      </div>
    </form>
  </div>
  <div class="col-md-6 text-end">
    <a href="/pacientes/nuevo" class="btn btn-success">Nuevo paciente</a>
  </div>
</div>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Cédula</th><th>Nombres</th><th>Apellidos</th><th>Teléfono</th><th>Correo</th><th>Estado</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($pacientes as $p): ?>
    <tr>
      <td><?= (int) $p['id'] ?></td>
      <td><?= Vista::e($p['identificacion']) ?></td>
      <td><?= Vista::e($p['nombres']) ?></td>
      <td><?= Vista::e($p['apellidos']) ?></td>
      <td><?= Vista::e($p['telefono']) ?></td>
      <td><?= Vista::e((string) $p['correo']) ?></td>
      <td>
        <?= (bool) $p['activo']
            ? '<span class="badge text-bg-success">Activo</span>'
            : '<span class="badge text-bg-secondary">Inactivo</span>' ?>
      </td>
      <td>
        <a href="/pacientes/editar?id=<?= (int) $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <?php if ((bool) $p['activo']): ?>
          <form method="post" action="/pacientes/desactivar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button class="btn btn-danger btn-sm">Desactivar</button>
          </form>
        <?php else: ?>
          <form method="post" action="/pacientes/activar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button class="btn btn-success btn-sm">Activar</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if ($pacientes === []): ?>
    <tr><td colspan="8" class="text-center text-secondary">No se encontraron pacientes.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
