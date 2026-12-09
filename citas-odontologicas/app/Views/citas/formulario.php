<!-- Archivo: app/Views/citas/formulario.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf;
$editando = !empty($cita['id']);
$slots = $disponibilidad['slots'] ?? []; ?>
<h1 class="h4 mb-3"><?= $editando ? 'Reprogramar cita' : 'Agendar cita' ?></h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<?php if (!$editando): ?>
  <form method="get" action="/citas/nuevo" class="row g-2 mb-3">
    <div class="col-md-3">
      <select name="odontologo_id" class="form-select">
        <option value="0">Seleccione odontólogo</option>
        <?php foreach ($odontologos as $o): ?>
          <option value="<?= (int) $o['id'] ?>" <?= $odontologoId === (int) $o['id'] ? 'selected' : '' ?>>
            <?= Vista::e($o['apellidos'] . ', ' . $o['nombres']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <input type="date" name="fecha" class="form-control" value="<?= Vista::e($fecha) ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-outline-primary w-100">Ver disponibilidad</button>
    </div>
  </form>
<?php endif; ?>

<form method="post" action="<?= $editando ? '/citas/actualizar' : '/citas/guardar' ?>">
  <?= Csrf::campo() ?>
  <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>">
    <p class="text-secondary">Cita actual: <?= Vista::e($cita['paciente']) ?> con <?= Vista::e($cita['odontologo']) ?>
      el <?= Vista::e(date('d/m/Y H:i', strtotime($cita['inicio']))) ?>.</p>
  <?php else: ?>
    <input type="hidden" name="odontologo_id" value="<?= (int) $odontologoId ?>">
    <div class="mb-3 col-md-6">
      <label class="form-label">Paciente</label>
      <select name="paciente_id" class="form-select" required>
        <option value="">Seleccione un paciente</option>
        <?php foreach ($pacientes as $p): ?>
          <option value="<?= (int) $p['id'] ?>"
            <?= (int) ($cita['paciente_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>>
            <?= Vista::e($p['identificacion'] . ' — ' . $p['nombres'] . ' ' . $p['apellidos']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>

  <div class="mb-3 col-md-6">
    <label class="form-label">Fecha y hora de inicio (la cita dura 30 minutos)</label>
    <?php if (!empty($slots)): ?>
      <div class="border rounded p-2">
        <?php foreach ($slots as $slot): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="inicio" value="<?= Vista::e($slot['valor']) ?>"
              <?= !$slot['ocupado'] ? 'required' : 'disabled' ?>>
            <label class="form-check-label <?= $slot['ocupado'] ? 'text-secondary' : '' ?>">
              <?= Vista::e($slot['etiqueta']) ?><?= $slot['ocupado'] ? ' — ocupado' : '' ?>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <input type="datetime-local" name="inicio" class="form-control" required
             value="<?= Vista::e($editando ? str_replace(' ', 'T', (string) $cita['inicio']) : (string) ($cita['inicio'] ?? '')) ?>">
      <div class="form-text">Use los bloques de 30 minutos dentro del horario del odontólogo.</div>
    <?php endif; ?>
  </div>

  <div class="mb-3 col-md-8">
    <label class="form-label">Motivo de la consulta (opcional)</label>
    <textarea name="motivo" class="form-control" rows="2"><?= Vista::e((string) ($cita['motivo'] ?? '')) ?></textarea>
  </div>

  <button class="btn btn-success"><?= $editando ? 'Reprogramar' : 'Agendar' ?></button>
  <a href="/citas" class="btn btn-secondary">Cancelar</a>
</form>
