<?php use App\Core\Vista; use App\Core\Csrf;
/* Archivo: app/Views/odontologos/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B
   Descripcion: Listado de odontologos con tabla, boton Nuevo, acciones Editar / Activar / Desactivar
   y acceso a los horarios del odontologo (RF-08). */ ?>
<h1 class="h4 mb-3">Gestión de odontólogos</h1>

<a href="/odontologos/nuevo" class="btn btn-success mb-3">Nuevo odontólogo</a>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Nombres</th><th>Apellidos</th><th>Especialidad</th><th>Estado</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($odontologos as $o): ?>
    <tr>
      <td><?= (int) $o['id'] ?></td>
      <td><?= Vista::e($o['nombres']) ?></td>
      <td><?= Vista::e($o['apellidos']) ?></td>
      <td><?= Vista::e($o['especialidad']) ?></td>
      <td>
        <?= (bool) $o['activo']
            ? '<span class="badge text-bg-success">Activo</span>'
            : '<span class="badge text-bg-secondary">Inactivo</span>' ?>
      </td>
      <td>
        <a href="/odontologos/editar?id=<?= (int) $o['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <a href="/horarios?odontologo=<?= (int) $o['id'] ?>" class="btn btn-info btn-sm">Horarios</a>
        <?php if ((bool) $o['activo']): ?>
          <form method="post" action="/odontologos/desactivar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
            <button class="btn btn-danger btn-sm">Desactivar</button>
          </form>
        <?php else: ?>
          <form method="post" action="/odontologos/activar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
            <button class="btn btn-success btn-sm">Activar</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if ($odontologos === []): ?>
    <tr><td colspan="6" class="text-center text-secondary">No hay odontólogos registrados.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
