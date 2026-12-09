<!-- Archivo: app/Views/citas/historial.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; use App\Core\Csrf;
$badge = ['creada' => 'primary', 'reprogramada' => 'warning', 'cancelada' => 'danger', 'atendida' => 'success']; ?>
<h1 class="h4 mb-3">Historial de la cita</h1>

<div class="card col-md-8 mb-3">
  <div class="card-body">
    <p class="mb-1"><strong>Paciente:</strong> <?= Vista::e($cita['paciente']) ?></p>
    <p class="mb-1"><strong>Odontólogo:</strong> <?= Vista::e($cita['odontologo']) ?></p>
    <p class="mb-1"><strong>Estado:</strong> <?= Vista::e($cita['estado']) ?></p>
    <p class="mb-0"><strong>Horario actual:</strong>
      <?= Vista::e(date('d/m/Y H:i', strtotime($cita['inicio']))) ?>
      – <?= Vista::e(date('H:i', strtotime($cita['fin']))) ?>
    </p>
  </div>
</div>

<table class="table table-bordered col-md-8">
  <thead>
    <tr><th>Fecha y hora</th><th>Acción</th><th>Usuario</th><th>Detalle</th><th>Horario anterior</th></tr>
  </thead>
  <tbody>
  <?php foreach ($historial as $h): ?>
    <tr>
      <td><?= Vista::e(date('d/m/Y H:i', strtotime($h['fecha']))) ?></td>
      <td><span class="badge text-bg-<?= $badge[$h['accion']] ?? 'secondary' ?>"><?= Vista::e($h['accion']) ?></span></td>
      <td><?= Vista::e($h['nombre_usuario']) ?></td>
      <td><?= Vista::e((string) $h['detalle']) ?></td>
      <td><?= $h['inicio_anterior'] ? Vista::e(date('d/m/Y H:i', strtotime($h['inicio_anterior']))) : '—' ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php if ($cita['estado'] === 'programada'): ?>
  <form method="post" action="/citas/atender" class="d-inline" onsubmit="return confirm('¿Marcar la cita como atendida?');">
    <?= Csrf::campo() ?>
    <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>">
    <button class="btn btn-success">Marcar como atendida</button>
  </form>
<?php endif; ?>
<a href="<?= ($usuario['rol'] ?? '') === 'odontologo' ? '/agenda' : '/citas' ?>" class="btn btn-secondary">
  <?= ($usuario['rol'] ?? '') === 'odontologo' ? 'Volver a la agenda' : 'Volver a citas' ?>
</a>
