<?php
/* Archivo: app/Views/odontologos/formulario.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B
   Descripcion: Formulario de nuevo y edicion de odontologo; el modo edicion se activa cuando existe un id;
   conserva los valores ingresados si la validacion falla; incluye token CSRF. */

use App\Core\Csrf;
use App\Core\Vista;

$editando = !empty($odontologo['id']);
?>

<h1 class="h4 mb-4"><?= $editando ? 'Editar odontólogo' : 'Nuevo odontólogo' ?></h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<form method="post" action="<?= $editando ? '/odontologos/actualizar' : '/odontologos/guardar' ?>" class="col-md-6">
  <?= Csrf::campo() ?>
  <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= (int) $odontologo['id'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Nombres</label>
    <input type="text" name="nombres" class="form-control" required
           value="<?= Vista::e($odontologo['nombres'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Apellidos</label>
    <input type="text" name="apellidos" class="form-control" required
           value="<?= Vista::e($odontologo['apellidos'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Especialidad</label>
    <input type="text" name="especialidad" class="form-control" required
           value="<?= Vista::e($odontologo['especialidad'] ?? '') ?>">
  </div>

  <button class="btn btn-success"><?= $editando ? 'Actualizar' : 'Guardar' ?></button>
  <a href="/odontologos" class="btn btn-secondary">Cancelar</a>
</form>
