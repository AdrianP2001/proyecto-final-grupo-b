<!-- Archivo: app/Views/pacientes/formulario.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf;
$editando = !empty($paciente['id']); ?>
<h1 class="h4 mb-4"><?= $editando ? 'Editar paciente' : 'Nuevo paciente' ?></h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<form method="post" action="<?= $editando ? '/pacientes/actualizar' : '/pacientes/guardar' ?>" class="col-md-7">
  <?= Csrf::campo() ?>
  <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= (int) $paciente['id'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Cédula / Identificación (10 dígitos)</label>
    <input type="text" name="identificacion" class="form-control" required maxlength="10"
           value="<?= Vista::e($paciente['identificacion'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Nombres</label>
    <input type="text" name="nombres" class="form-control" required
           value="<?= Vista::e($paciente['nombres'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Apellidos</label>
    <input type="text" name="apellidos" class="form-control" required
           value="<?= Vista::e($paciente['apellidos'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Teléfono</label>
    <input type="text" name="telefono" class="form-control" required
           value="<?= Vista::e($paciente['telefono'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Correo electrónico (opcional)</label>
    <input type="email" name="correo" class="form-control"
           value="<?= Vista::e($paciente['correo'] ?? '') ?>">
  </div>

  <button class="btn btn-success"><?= $editando ? 'Actualizar' : 'Guardar' ?></button>
  <a href="/pacientes" class="btn btn-secondary">Cancelar</a>
</form>
