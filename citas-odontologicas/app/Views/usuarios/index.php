<!-- Archivo: app/Views/usuarios/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf; ?>
<h1 class="h4 mb-3">Gestión de usuarios</h1>

<div class="mb-3 text-end">
  <a href="/usuarios/nuevo" class="btn btn-success">Nuevo usuario</a>
</div>

<table class="table table-bordered table-striped">
  <thead>
    <tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Odontólogo vinculado</th><th>Estado</th><th>Acciones</th></tr>
  </thead>
  <tbody>
  <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><?= (int) $u['id'] ?></td>
      <td><?= Vista::e($u['nombre_usuario']) ?></td>
      <td><span class="badge text-bg-info"><?= Vista::e($u['rol']) ?></span></td>
      <td>
        <?= !empty($u['odontologo_id'])
            ? Vista::e($u['od_apellidos'] . ', ' . $u['od_nombres'])
            : '—' ?>
      </td>
      <td>
        <?= (bool) $u['activo']
            ? '<span class="badge text-bg-success">Activo</span>'
            : '<span class="badge text-bg-secondary">Inactivo</span>' ?>
      </td>
      <td>
        <a href="/usuarios/editar?id=<?= (int) $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <?php if ((bool) $u['activo']): ?>
          <form method="post" action="/usuarios/desactivar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <button class="btn btn-danger btn-sm">Desactivar</button>
          </form>
        <?php else: ?>
          <form method="post" action="/usuarios/activar" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <button class="btn btn-success btn-sm">Activar</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
