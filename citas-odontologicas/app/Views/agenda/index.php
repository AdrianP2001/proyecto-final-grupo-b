<!-- Archivo: app/Views/agenda/index.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B -->
<?php use App\Core\Vista; ?>
<h1 class="h4 mb-3">Agenda de citas</h1>

<form method="get" action="/agenda" class="row g-2 mb-3">
  <div class="col-md-3">
    <select name="odontologo_id" class="form-select">
      <option value="">Todos los odontólogos</option>
      <?php foreach ($odontologos as $o): ?>
        <option value="<?= (int) $o['id'] ?>" <?= (int) $odontologoId === (int) $o['id'] ? 'selected' : '' ?>>
          <?= Vista::e($o['apellidos'] . ', ' . $o['nombres']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select name="estado" class="form-select">
      <option value="">Todos los estados</option>
      <?php foreach ($estados as $clave => $etiqueta): ?>
        <option value="<?= $clave ?>" <?= $estado === $clave ? 'selected' : '' ?>><?= Vista::e($etiqueta) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-primary w-100">Filtrar</button>
  </div>
  <div class="col-md-5 text-end">
    <?php if (in_array($usuario['rol'] ?? '', ['administrador', 'recepcionista'], true)): ?>
      <a href="/citas/nuevo" class="btn btn-success">Nueva cita</a>
    <?php endif; ?>
  </div>
</form>

<div id="calendar" class="bg-white p-2 rounded"></div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const params = new URLSearchParams(window.location.search);
  const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    locale: 'es',
    initialView: 'dayGridMonth',
    initialDate: <?= json_encode($fecha) ?>,
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día' },
    events: {
      url: '/agenda/eventos',
      method: 'GET',
      extraParams: {
        odontologo_id: params.get('odontologo_id') || '',
        estado: params.get('estado') || ''
      }
    },
    eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
    eventClick: function (info) {
      if (info.event.url) {
        window.location.href = info.event.url;
      }
    }
  });
  calendar.render();
});
</script>
