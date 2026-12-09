<!-- Archivo: app/Views/usuarios/formulario.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf;
$editando = !empty($usuario['id']);
$vinculoActual = (int) ($usuario['odontologo_id'] ?? 0); ?>
<h1 class="h4 mb-4"><?= $editando ? 'Editar usuario' : 'Nuevo usuario' ?></h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<form method="post" action="<?= $editando ? '/usuarios/actualizar' : '/usuarios/guardar' ?>" class="col-md-7">
  <?= Csrf::campo() ?>
  <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Nombre de usuario</label>
    <input type="text" name="nombre_usuario" class="form-control" required maxlength="50"
           value="<?= Vista::e($usuario['nombre_usuario'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Rol</label>
    <select name="rol_id" class="form-select" required>
      <?php foreach ($roles as $rol): ?>
        <option value="<?= (int) $rol['id'] ?>"
          <?= (int) ($usuario['rol_id'] ?? 0) === (int) $rol['id'] ? 'selected' : '' ?>>
          <?= Vista::e($rol['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Clave <?= $editando ? '(vacía = mantener la actual)' : '(mínimo 8 caracteres)' ?></label>
    <input type="password" name="clave" class="form-control" minlength="8" autocomplete="new-password"
           <?= $editando ? '' : 'required' ?>>
  </div>

  <div class="mb-3">
    <label class="form-label">Vincular con odontólogo (opcional)</label>
    <select name="odontologo_id" class="form-select">
      <option value="0">Sin vincular</option>
      <?php foreach ($odontologos as $o): ?>
        <option value="<?= (int) $o['id'] ?>" <?= $vinculoActual === (int) $o['id'] ? 'selected' : '' ?>>
          <?= Vista::e($o['apellidos'] . ', ' . $o['nombres'] . ' — ' . $o['especialidad']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <div class="form-text">Solo los odontólogos sin usuario aparecen en la lista.</div>
  </div>

  <button class="btn btn-success"><?= $editando ? 'Actualizar' : 'Guardar' ?></button>
  <a href="/usuarios" class="btn btn-secondary">Cancelar</a>
</form>
