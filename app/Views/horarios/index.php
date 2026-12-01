<!-- Archivo: app/Views/horarios/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf; ?>
<h1 class="h4 mb-3">Horarios de atención</h1>

<form method="get" action="/horarios" class="row g-2 mb-3">
  <div class="col-md-4">
    <select name="odontologo" class="form-select">
      <?php foreach ($odontologos as $o): ?>
        <option value="<?= (int) $o['id'] ?>" <?= ($odontologoId === (int) $o['id']) ? 'selected' : '' ?>>
          <?= Vista::e($o['apellidos'] . ', ' . $o['nombres']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-primary w-100">Filtrar</button>
  </div>
  <div class="col-md-6 text-end">
    <a href="/odontologos" class="btn btn-secondary">Volver a odontólogos</a>
  </div>
</form>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= Vista::e($error) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h2 class="h6">Agregar franja horaria</h2>
    <form method="post" action="/horarios/guardar" class="row g-2 align-items-end">
      <?= Csrf::campo() ?>
      <input type="hidden" name="odontologo_id" value="<?= $odontologoId ?>">
      <div class="col-md-3">
        <label class="form-label">Día</label>
        <select name="dia_semana" class="form-select" required>
          <?php foreach ($dias as $n => $nombre): ?>
            <option value="<?= $n ?>"><?= Vista::e($nombre) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Hora inicio</label>
        <input type="time" name="hora_inicio" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Hora fin</label>
        <input type="time" name="hora_fin" class="form-control" required>
      </div>
      <div class="col-md-2">
        <button class="btn btn-success w-100">Agregar</button>
      </div>
    </form>
    <div class="form-text">Las horas deben terminar en bloques de 30 minutos (00 o 30) y no pueden cruzarse con otra franja del mismo día.</div>
  </div>
</div>

<table class="table table-bordered table-striped">
  <thead>
    <tr><th>Día</th><th>Inicio</th><th>Fin</th><th>Acción</th></tr>
  </thead>
  <tbody>
  <?php foreach ($horarios as $h): ?>
    <tr>
      <td><?= Vista::e($dias[(int) $h['dia_semana']] ?? $h['dia_semana']) ?></td>
      <td><?= Vista::e(substr($h['hora_inicio'], 0, 5)) ?></td>
      <td><?= Vista::e(substr($h['hora_fin'], 0, 5)) ?></td>
      <td>
        <form method="post" action="/horarios/eliminar" style="display:inline;">
          <?= Csrf::campo() ?>
          <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
          <input type="hidden" name="odontologo_id" value="<?= (int) $h['odontologo_id'] ?>">
          <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if ($horarios === []): ?>
    <tr><td colspan="4" class="text-center text-secondary">No hay horarios registrados para este odontólogo.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
