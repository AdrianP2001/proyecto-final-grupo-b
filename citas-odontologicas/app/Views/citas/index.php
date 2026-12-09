<!-- Archivo: app/Views/citas/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf;
$badge = ['programada' => 'primary', 'atendida' => 'success', 'cancelada' => 'danger'];
$texto = ['programada' => 'Programada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada']; ?>
<h1 class="h4 mb-3">Citas odontológicas</h1>

<form method="get" action="/citas" class="row g-2 mb-3">
  <div class="col-md-3">
    <select name="odontologo_id" class="form-select">
      <option value="">Todos los odontólogos</option>
      <?php foreach ($odontologos as $o): ?>
        <option value="<?= (int) $o['id'] ?>" <?= (int) ($filtros['odontologo_id'] ?? 0) === (int) $o['id'] ? 'selected' : '' ?>>
          <?= Vista::e($o['apellidos'] . ', ' . $o['nombres']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select name="estado" class="form-select">
      <option value="">Todos los estados</option>
      <?php foreach ($estados as $clave => $etiqueta): ?>
        <option value="<?= $clave ?>" <?= ($filtros['estado'] ?? '') === $clave ? 'selected' : '' ?>><?= Vista::e($etiqueta) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <input type="date" name="desde" class="form-control" value="<?= Vista::e($filtros['desde'] ?? '') ?>">
  </div>
  <div class="col-md-2">
    <input type="date" name="hasta" class="form-control" value="<?= Vista::e($filtros['hasta'] ?? '') ?>">
  </div>
  <div class="col-md-3 text-end">
    <button class="btn btn-outline-primary">Filtrar</button>
    <a href="/citas/nuevo" class="btn btn-success">Nueva cita</a>
  </div>
</form>

<table class="table table-bordered table-striped">
  <thead>
    <tr><th>Fecha y hora</th><th>Paciente</th><th>Odontólogo</th><th>Estado</th><th>Motivo</th><th>Acciones</th></tr>
  </thead>
  <tbody>
  <?php foreach ($citas as $c): ?>
    <tr>
      <td><?= Vista::e(date('d/m/Y H:i', strtotime($c['inicio']))) ?></td>
      <td><?= Vista::e($c['paciente']) ?></td>
      <td><?= Vista::e($c['odontologo']) ?></td>
      <td><span class="badge text-bg-<?= $badge[$c['estado']] ?? 'secondary' ?>"><?= $texto[$c['estado']] ?? Vista::e($c['estado']) ?></span></td>
      <td><?= Vista::e((string) $c['motivo']) ?></td>
      <td>
        <a href="/citas/historial?id=<?= (int) $c['id'] ?>" class="btn btn-secondary btn-sm">Historial</a>
        <?php if ($c['estado'] === 'programada'): ?>
          <a href="/citas/editar?id=<?= (int) $c['id'] ?>" class="btn btn-warning btn-sm">Reprogramar</a>
          <a href="/citas/cancelar?id=<?= (int) $c['id'] ?>" class="btn btn-danger btn-sm">Cancelar</a>
          <form method="post" action="/citas/atender" style="display:inline;">
            <?= Csrf::campo() ?>
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="btn btn-success btn-sm">Atender</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if ($citas === []): ?>
    <tr><td colspan="6" class="text-center text-secondary">No hay citas con los filtros seleccionados.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
