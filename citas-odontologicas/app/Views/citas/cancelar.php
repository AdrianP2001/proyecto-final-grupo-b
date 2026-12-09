<!-- Archivo: app/Views/citas/cancelar.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf; ?>
<h1 class="h4 mb-3">Cancelar cita</h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<div class="card col-md-7 mb-3">
  <div class="card-body">
    <p class="mb-1"><strong>Paciente:</strong> <?= Vista::e($cita['paciente']) ?></p>
    <p class="mb-1"><strong>Odontólogo:</strong> <?= Vista::e($cita['odontologo']) ?></p>
    <p class="mb-1"><strong>Fecha y hora:</strong> <?= Vista::e(date('d/m/Y H:i', strtotime($cita['inicio']))) ?></p>
    <p class="mb-0"><strong>Motivo registrado:</strong> <?= Vista::e((string) $cita['motivo']) ?></p>
  </div>
</div>

<form method="post" action="/citas/procesarCancelar" class="col-md-7">
  <?= Csrf::campo() ?>
  <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>">
  <div class="mb-3">
    <label class="form-label">Motivo de la cancelación (obligatorio)</label>
    <textarea name="motivo" class="form-control" rows="3" required></textarea>
  </div>
  <button class="btn btn-danger">Confirmar cancelación</button>
  <a href="/citas" class="btn btn-secondary">Volver</a>
</form>
