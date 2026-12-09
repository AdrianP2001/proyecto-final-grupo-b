<?php

/**
 * Archivo: app/Services/HorarioService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de RF-08 (horarios de atencion del odontologo): dias validos, horas en bloques
 *              de 30 minutos, fin posterior al inicio y sin cruces con otro horario del mismo dia.
 */
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\CitaRepository;
use App\Repositories\HorarioRepository;
use App\Repositories\OdontologoRepository;

final class HorarioService
{
    public function __construct(
        private ?HorarioRepository $horarios = null,
        private ?OdontologoRepository $odontologos = null,
        private ?CitaRepository $citas = null
    ) {
        $this->horarios ??= new HorarioRepository();
        $this->odontologos ??= new OdontologoRepository();
        $this->citas ??= new CitaRepository();
    }

    /** @return array<int,array<string,mixed>> */
    public function listar(int $odontologoId): array
    {
        $this->exigeOdontologo($odontologoId);
        return $this->horarios->listarPorOdontologo($odontologoId);
    }

    public function guardar(int $odontologoId, int $dia, string $inicio, string $fin): int
    {
        $this->exigeOdontologoActivo($odontologoId);

        if ($dia < 1 || $dia > 7) {
            throw new ValidacionException('Seleccione un dia de la semana valido (1 = lunes ... 7 = domingo).');
        }
        if (!$this->esFormatoHora($inicio) || !$this->esFormatoHora($fin)) {
            throw new ValidacionException('La hora debe tener el formato HH:MM (por ejemplo 08:00).');
        }
        if ($fin <= $inicio) {
            throw new ValidacionException('La hora de fin debe ser posterior a la hora de inicio.');
        }
        if (!$this->esBloque30($inicio) || !$this->esBloque30($fin)) {
            throw new ValidacionException('Las horas deben iniciar y terminar en bloques de 30 minutos (minutos 00 o 30).');
        }
        if ($this->horarios->cruza($odontologoId, $dia, $inicio, $fin, null)) {
            throw new ReglaNegocioException('El horario se cruza con otro ya registrado para ese odontologo en ese dia.');
        }
        return $this->horarios->crear($odontologoId, $dia, $inicio, $fin);
    }

    public function eliminar(int $id): void
    {
        $horario = $this->horarios->buscarPorId($id);
        if ($horario === null) {
            throw new NoEncontradoException('El horario que intenta eliminar no existe.');
        }
        // No se puede eliminar una franja que todavia tiene citas programadas.
        $pendientes = $this->citas->hayFuturasEnHorario($horario);
        if ($pendientes > 0) {
            throw new ReglaNegocioException("No se puede eliminar el horario: tiene $pendientes cita(s) programada(s) dentro de el.");
        }
        $this->horarios->eliminar($id);
    }

    /** @return array<int,string> */
    public function nombresDias(): array
    {
        return [
            1 => 'Lunes', 2 => 'Martes', 3 => 'Miercoles', 4 => 'Jueves',
            5 => 'Viernes', 6 => 'Sabado', 7 => 'Domingo',
        ];
    }

    private function exigeOdontologo(int $id): array
    {
        $od = $this->odontologos->buscarPorId($id);
        if ($od === null) {
            throw new NoEncontradoException('El odontologo indicado no existe.');
        }
        return $od;
    }

    private function exigeOdontologoActivo(int $id): array
    {
        $od = $this->exigeOdontologo($id);
        if (!(bool) $od['activo']) {
            throw new ReglaNegocioException('El odontologo esta desactivado; no se le pueden registrar horarios.');
        }
        return $od;
    }

    private function esFormatoHora(string $hora): bool
    {
        return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora);
    }

    private function esBloque30(string $hora): bool
    {
        $minutos = (int) substr($hora, 3, 2);
        return $minutos === 0 || $minutos === 30;
    }
}
