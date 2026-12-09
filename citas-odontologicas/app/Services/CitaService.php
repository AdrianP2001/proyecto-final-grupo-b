<?php

/**
 * Archivo: app/Services/CitaService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de M4 Citas (RF-09 a RF-12): duracion de 30 minutos, solo dentro del horario
 *              del odontologo, sin agendar en el pasado, sin cruces para odontologo ni paciente (bloqueo FOR UPDATE
 *              dentro de transaccion), reprogramacion, cancelacion con motivo, atencion y registro en historial_citas.
 */
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\CitaRepository;
use App\Repositories\HorarioRepository;
use App\Repositories\OdontologoRepository;
use App\Repositories\PacienteRepository;

final class CitaService
{
    public function __construct(
        private ?CitaRepository $citas = null,
        private ?HorarioRepository $horarios = null,
        private ?PacienteRepository $pacientes = null,
        private ?OdontologoRepository $odontologos = null
    ) {
        $this->citas ??= new CitaRepository();
        $this->horarios ??= new HorarioRepository();
        $this->pacientes ??= new PacienteRepository();
        $this->odontologos ??= new OdontologoRepository();
    }

    /** @param array<string,mixed> $filtros @return array<int,array<string,mixed>> */
    public function listar(array $filtros): array
    {
        return $this->citas->listar($filtros);
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        return $this->citas->buscarPorId($id);
    }

    /** @return array<int,array<string,mixed>> */
    public function historial(int $citaId): array
    {
        return $this->citas->historialPorCita($citaId);
    }

    /**
     * Disponibilidad de 30 minutos de un odontologo en una fecha, marcando los huecos ocupados.
     * @return array<string,mixed>
     */
    public function disponibles(int $odontologoId, string $fechaYmd): array
    {
        $this->exigeOdontologoActivo($odontologoId);
        $fecha = \DateTime::createFromFormat('Y-m-d', $fechaYmd);
        if ($fecha === false) {
            throw new ValidacionException('La fecha indicada no tiene el formato AAAA-MM-DD.');
        }
        $dia = (int) $fecha->format('N');
        $franjas = $this->horarios->horariosDelDia($odontologoId, $dia);
        $ocupadas = $this->citas->ocupadasEnFecha($odontologoId, $fechaYmd);
        $slots = [];
        foreach ($franjas as $franja) {
            $inicio = strtotime($fechaYmd . ' ' . $franja['hora_inicio']);
            $limite = strtotime($fechaYmd . ' ' . $franja['hora_fin']);
            for ($t = $inicio; $t + 1800 <= $limite; $t += 1800) {
                $fin = $t + 1800;
                $slots[] = [
                    'valor' => date('Y-m-d\TH:i', $t),
                    'etiqueta' => date('H:i', $t) . ' - ' . date('H:i', $fin),
                    'ocupado' => $this->haySolapa($ocupadas, $t, $fin),
                ];
            }
        }
        return ['fecha' => $fechaYmd, 'dia' => $dia, 'slots' => $slots];
    }

    public function guardar(int $odontologoId, int $pacienteId, string $inicioStr, ?string $motivo, int $usuarioId): int
    {
        [$inicio, $fin] = $this->validarAgenda($odontologoId, $pacienteId, $inicioStr, null);
        $pdo = Database::conexion();
        $pdo->beginTransaction();
        try {
            $bloqueadas = $this->citas->bloquearSolapadas($odontologoId, $pacienteId, $inicio, $fin, null);
            if ($bloqueadas !== []) {
                throw new ReglaNegocioException('Ese horario ya esta reservado para el odontologo o para el paciente.');
            }
            $id = $this->citas->insertar([
                'paciente_id' => $pacienteId,
                'odontologo_id' => $odontologoId,
                'inicio' => $inicio,
                'fin' => $fin,
                'motivo' => $motivo !== null ? trim($motivo) : null,
                'creada_por' => $usuarioId,
            ]);
            $this->citas->registrarHistorial($id, $usuarioId, 'creada', null, 'Cita agendada por primera vez.');
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function reprogramar(int $citaId, string $inicioStr, int $usuarioId): void
    {
        $cita = $this->existeProgramada($citaId);
        [$inicio, $fin] = $this->validarAgenda((int) $cita['odontologo_id'], (int) $cita['paciente_id'], $inicioStr, $citaId);
        $pdo = Database::conexion();
        $pdo->beginTransaction();
        try {
            $bloqueadas = $this->citas->bloquearSolapadas((int) $cita['odontologo_id'], (int) $cita['paciente_id'], $inicio, $fin, $citaId);
            if ($bloqueadas !== []) {
                throw new ReglaNegocioException('El nuevo horario se cruza con otra cita del odontologo o del paciente.');
            }
            $this->citas->actualizarFechas($citaId, $inicio, $fin);
            $this->citas->registrarHistorial($citaId, $usuarioId, 'reprogramada', $cita['inicio'], 'Cita reprogramada de ' . $cita['inicio'] . ' a ' . $inicio . '.');
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function cancelar(int $citaId, string $motivo, int $usuarioId): void
    {
        $cita = $this->existeProgramada($citaId);
        $motivo = trim($motivo);
        if ($motivo === '') {
            throw new ValidacionException('Debe indicar el motivo de la cancelacion.');
        }
        $this->enTransaccion(function () use ($citaId, $usuarioId, $motivo): void {
            $this->citas->cambiarEstado($citaId, 'cancelada', null);
            $this->citas->registrarHistorial($citaId, $usuarioId, 'cancelada', null, 'Cancelada: ' . $motivo);
        });
    }

    public function atender(int $citaId, int $usuarioId): void
    {
        $this->existeProgramada($citaId);
        $this->enTransaccion(function () use ($citaId, $usuarioId): void {
            $this->citas->cambiarEstado($citaId, 'atendida', null);
            $this->citas->registrarHistorial($citaId, $usuarioId, 'atendida', null, 'Cita marcada como atendida.');
        });
    }

    /** Id del odontologo vinculado al usuario, o null (para limitar lo que ve un odontologo). */
    public function odontologoDelUsuario(int $usuarioId): ?int
    {
        return $this->citas->odontologoDeUsuario($usuarioId);
    }

    /** Ejecuta $accion dentro de una transaccion: si algo falla, se deshace todo. */
    private function enTransaccion(callable $accion): void
    {
        $pdo = Database::conexion();
        $pdo->beginTransaction();
        try {
            $accion();
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function etiquetaEstado(string $estado): string
    {
        return ['programada' => 'Programada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'][$estado] ?? $estado;
    }

    /**
     * Validaciones compartidas de agendado y reprogramacion.
     * @return array{0:string,1:string} inicio y fin en formato SQL
     */
    private function validarAgenda(int $odontologoId, int $pacienteId, string $inicioStr, ?int $excluirCitaId): array
    {
        $this->exigeOdontologoActivo($odontologoId);
        $paciente = $this->pacientes->buscarPorId($pacienteId);
        if ($paciente === null || !(bool) $paciente['activo']) {
            throw new ReglaNegocioException('El paciente no existe o esta desactivado.');
        }

        $zona = new \DateTimeZone('America/Guayaquil');
        $dt = \DateTime::createFromFormat('Y-m-d\TH:i', $inicioStr, $zona)
            ?: \DateTime::createFromFormat('Y-m-d H:i:s', $inicioStr, $zona);
        if ($dt === false) {
            throw new ValidacionException('La fecha y hora de inicio no es valida.');
        }
        $ahora = new \DateTime('now', $zona);
        # La comparacion de objetos DateTime debe hacerse por marca de tiempo, no con operadores < o <=
        if ($dt->getTimestamp() <= $ahora->getTimestamp()) {
            throw new ReglaNegocioException('No se puede agendar una cita en el pasado.');
        }

        # Las citas empiezan en punto o y media (bloques de 30 minutos)
        if ((int) $dt->format('i') % 30 !== 0) {
            throw new ValidacionException('La hora de inicio debe ser en punto o y media (por ejemplo 08:00 o 08:30).');
        }

        $finDt = clone $dt;
        $finDt->modify('+30 minutes');
        $inicio = $dt->format('Y-m-d H:i:s');
        $fin = $finDt->format('Y-m-d H:i:s');

        $dia = (int) $dt->format('N');
        $horaInicio = $dt->format('H:i:s');
        $horaFin = $finDt->format('H:i:s');
        $dentroDeHorario = false;
        foreach ($this->horarios->horariosDelDia($odontologoId, $dia) as $franja) {
            if ($horaInicio >= $franja['hora_inicio'] && $horaFin <= $franja['hora_fin']) {
                $dentroDeHorario = true;
                break;
            }
        }
        if (!$dentroDeHorario) {
            throw new ReglaNegocioException('La cita queda fuera del horario de atencion del odontologo para ese dia (bloques de 30 minutos dentro de su horario).');
        }
        return [$inicio, $fin];
    }

    /** @return array<string,mixed> */
    private function exigeOdontologoActivo(int $id): array
    {
        $od = $this->odontologos->buscarPorId($id);
        if ($od === null) {
            throw new NoEncontradoException('El odontologo indicado no existe.');
        }
        if (!(bool) $od['activo']) {
            throw new ReglaNegocioException('El odontologo esta desactivado y no recibe nuevas citas.');
        }
        return $od;
    }

    /** @return array<string,mixed> */
    private function existeProgramada(int $id): array
    {
        $cita = $this->citas->buscarPorId($id);
        if ($cita === null) {
            throw new NoEncontradoException('La cita no existe.');
        }
        if ($cita['estado'] !== 'programada') {
            throw new ReglaNegocioException('Solo las citas en estado programada pueden reprogramarse, cancelarse o atenderse.');
        }
        return $cita;
    }

    /** @param array<int,array<string,mixed>> $ocupadas */
    private function haySolapa(array $ocupadas, int $inicio, int $fin): bool
    {
        foreach ($ocupadas as $cita) {
            $ci = strtotime($cita['inicio']);
            $cf = strtotime($cita['fin']);
            if ($inicio < $cf && $fin > $ci) {
                return true;
            }
        }
        return false;
    }
}
