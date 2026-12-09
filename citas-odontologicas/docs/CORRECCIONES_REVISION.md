# Correcciones de la revisión del código

Revisión estática del proyecto antes de ejecutarlo (sin PHP disponible). Se corrigieron estos defectos.

## Errores que impedían que funcionara

| # | Archivo | Problema | Corrección |
| --- | --- | --- | --- |
| 1 | `CitaRepository::eventosRango` | `$params[':oid' => ...]` es un error de sintaxis de PHP: toda página que cargaba esta clase fallaba (Citas, Agenda, desactivar odontólogo) | `$params[':oid'] = ...` (2 líneas) |
| 2 | `HorarioRepository::cruza` | El mismo error de sintaxis: Horarios no cargaba | `$params[':ex'] = ...` |
| 3 | `CitaRepository::bloquearSolapadas` | El parámetro `:ex` se repetía en la misma consulta; con `EMULATE_PREPARES=false` MySQL lo rechaza (HY093) y agendar o reprogramar daban error 500 | Consulta armada por columna, con `:ex` una sola vez |
| 4 | `PacienteRepository::listar` | `:b` repetido 4 veces: la búsqueda de pacientes daba error 500 | `:b1` a `:b4` |
| 5 | `CitaService::validarAgenda` | Se comparaba `'08:00'` con `'08:00:00'` como texto: la primera hora de cada franja (08:00 y 14:00) se rechazaba como «fuera de horario» | Se comparan `H:i:s` con `H:i:s` |

## Reglas que faltaban

- No se puede eliminar un horario con citas programadas (`HorarioService`).
- No se puede desactivar un paciente con citas programadas (`PacienteService`).
- Las citas deben empezar en punto o y media (`CitaService`).
- Un usuario no puede desactivarse a sí mismo (`UsuarioController`).
- Cancelar ya no sobrescribe el motivo de la consulta; el motivo de cancelación queda en el historial.
- Cancelar y atender se ejecutan en una transacción (cita + historial).

## Control por rol

- El odontólogo solo ve su propia agenda y solo puede abrir y atender sus citas. Si su usuario no está vinculado a un odontólogo, recibe un mensaje claro.
- Rutas `/citas/historial` y `/citas/atender` abiertas al rol odontólogo (con verificación de propiedad).
- La vista de historial tiene el botón «Marcar como atendida».

## Otros

- Agenda: archivo de idioma de FullCalendar 5 corregido (`locales-all.min.js`).

## Pendiente

Ejecutar `docs/PLAN_PRUEBAS.md` en Docker. Este código se revisó sin ejecutarlo.
