<?php

/**
 * Archivo: app/Controllers/CitaController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de M4 Citas (RF-09 a RF-12): listar con filtros, agendar, reprogramar, cancelar con
 *              motivo, marcar atendida y ver el historial. Roles permitidos: administrador y recepcionista.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoAutorizadoException;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\OdontologoRepository;
use App\Repositories\PacienteRepository;
use App\Services\CitaService;

final class CitaController
{
    public function index(): void
    {
        $filtros = [
            'odontologo_id' => (int) ($_GET['odontologo_id'] ?? 0) ?: null,
            'estado' => (string) ($_GET['estado'] ?? ''),
            'desde' => (string) ($_GET['desde'] ?? ''),
            'hasta' => (string) ($_GET['hasta'] ?? ''),
        ];
        $filtros = array_filter($filtros, static fn($v) => $v !== '' && $v !== null);

        Vista::render('citas/index', [
            'citas' => (new CitaService())->listar($filtros),
            'odontologos' => (new OdontologoRepository())->listar(),
            'filtros' => $filtros,
            'estados' => ['programada' => 'Programada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'],
        ]);
    }

    public function nuevo(): void
    {
        $service = new CitaService();
        $odontologoId = (int) ($_GET['odontologo_id'] ?? 0);
        $fecha = (string) ($_GET['fecha'] ?? date('Y-m-d'));
        $error = null;
        try {
            $disponibilidad = $odontologoId > 0
                ? $service->disponibles($odontologoId, $fecha)
                : ['fecha' => $fecha, 'slots' => []];
        } catch (ReglaNegocioException | NoEncontradoException | ValidacionException $e) {
            $error = $e->getMessage();
            $disponibilidad = ['fecha' => $fecha, 'slots' => []];
        }

        Vista::render('citas/formulario', [
            'cita' => null,
            'error' => $error,
            'odontologos' => (new OdontologoRepository())->listar(),
            'pacientes' => (new PacienteRepository())->listar(),
            'disponibilidad' => $disponibilidad,
            'odontologoId' => $odontologoId,
            'fecha' => $fecha,
        ]);
    }

    public function guardar(): void
    {
        try {
            (new CitaService())->guardar(
                (int) ($_POST['odontologo_id'] ?? 0),
                (int) ($_POST['paciente_id'] ?? 0),
                (string) ($_POST['inicio'] ?? ''),
                (string) ($_POST['motivo'] ?? ''),
                (int) Sesion::usuario()['id']
            );
            Sesion::flash('success', 'Cita agendada correctamente.');
            Vista::redirigir('/citas');
        } catch (ValidacionException | ReglaNegocioException | NoEncontradoException $e) {
            $this->formularioConError($e->getMessage());
        }
    }

    public function editar(): void
    {
        $cita = (new CitaService())->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($cita === null) {
            throw new NoEncontradoException('La cita solicitada no existe.');
        }
        Vista::render('citas/formulario', [
            'cita' => $cita,
            'error' => null,
            'odontologos' => (new OdontologoRepository())->listar(),
            'pacientes' => (new PacienteRepository())->listar(),
            'disponibilidad' => ['fecha' => substr($cita['inicio'], 0, 10), 'slots' => []],
            'odontologoId' => (int) $cita['odontologo_id'],
            'fecha' => substr($cita['inicio'], 0, 10),
        ]);
    }

    public function actualizar(): void
    {
        try {
            (new CitaService())->reprogramar(
                (int) ($_POST['id'] ?? 0),
                (string) ($_POST['inicio'] ?? ''),
                (int) Sesion::usuario()['id']
            );
            Sesion::flash('success', 'Cita reprogramada.');
            Vista::redirigir('/citas');
        } catch (ValidacionException | ReglaNegocioException | NoEncontradoException $e) {
            $this->formularioConError($e->getMessage(), (int) ($_POST['id'] ?? 0));
        }
    }

    public function cancelar(): void
    {
        $cita = (new CitaService())->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($cita === null) {
            throw new NoEncontradoException('La cita solicitada no existe.');
        }
        Vista::render('citas/cancelar', ['cita' => $cita, 'error' => null]);
    }

    public function procesarCancelar(): void
    {
        try {
            (new CitaService())->cancelar(
                (int) ($_POST['id'] ?? 0),
                (string) ($_POST['motivo'] ?? ''),
                (int) Sesion::usuario()['id']
            );
            Sesion::flash('success', 'Cita cancelada.');
            Vista::redirigir('/citas');
        } catch (ValidacionException | ReglaNegocioException $e) {
            $cita = (new CitaService())->buscarPorId((int) ($_POST['id'] ?? 0));
            Vista::render('citas/cancelar', [
                'cita' => $cita,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function atender(): void
    {
        $service = new CitaService();
        $citaId = (int) ($_POST['id'] ?? 0);
        try {
            $cita = $service->buscarPorId($citaId);
            if ($cita !== null) {
                $this->exigirCitaPropia($cita);
            }
            $service->atender($citaId, (int) Sesion::usuario()['id']);
            Sesion::flash('success', 'Cita marcada como atendida.');
        } catch (ReglaNegocioException | NoEncontradoException $e) {
            Sesion::flash('danger', $e->getMessage());
        }
        // El odontologo no tiene la lista de citas: vuelve a su agenda.
        Vista::redirigir((Sesion::usuario()['rol'] ?? '') === 'odontologo' ? '/agenda' : '/citas');
    }

    public function historial(): void
    {
        $service = new CitaService();
        $cita = $service->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($cita === null) {
            throw new NoEncontradoException('La cita solicitada no existe.');
        }
        $this->exigirCitaPropia($cita);
        Vista::render('citas/historial', [
            'cita' => $cita,
            'historial' => $service->historial((int) $cita['id']),
        ]);
    }

    /** @param array<string,mixed> $cita */
    private function formularioConError(string $error, ?int $citaId = null): void
    {
        $service = new CitaService();
        if ($citaId !== null) {
            $cita = $service->buscarPorId($citaId) ?? [];
            # Conserva lo que escribio el usuario en el intento fallido de reprogramacion
            $cita['inicio'] = (string) ($_POST['inicio'] ?? $cita['inicio'] ?? '');
            $cita['motivo'] = (string) ($_POST['motivo'] ?? $cita['motivo'] ?? '');
            $odontologoId = (int) ($cita['odontologo_id'] ?? 0);
            $fecha = substr((string) ($cita['inicio'] ?? ''), 0, 10);
            $disponibilidad = ['fecha' => $fecha, 'slots' => []];
        } else {
            $cita = [
                'id' => null,
                'paciente_id' => (int) ($_POST['paciente_id'] ?? 0),
                'inicio' => (string) ($_POST['inicio'] ?? ''),
                'motivo' => (string) ($_POST['motivo'] ?? ''),
            ];
            $odontologoId = (int) ($_POST['odontologo_id'] ?? 0);
            $fecha = (string) ($_POST['fecha'] ?? '');
            $disponibilidad = ['fecha' => $fecha, 'slots' => []];
        }
        Vista::render('citas/formulario', [
            'cita' => $cita,
            'error' => $error,
            'odontologos' => (new OdontologoRepository())->listar(),
            'pacientes' => (new PacienteRepository())->listar(),
            'disponibilidad' => $disponibilidad,
            'odontologoId' => $odontologoId,
            'fecha' => $fecha,
        ], 422);
    }

    /**
     * Un odontologo solo puede ver y atender sus propias citas; los demas roles no tienen restriccion.
     *
     * @param array<string,mixed> $cita
     * @throws NoAutorizadoException si la cita es de otro odontologo o el usuario no esta vinculado
     */
    private function exigirCitaPropia(array $cita): void
    {
        $usuario = Sesion::usuario();
        if (($usuario['rol'] ?? '') !== 'odontologo') {
            return;
        }
        $propio = (new CitaService())->odontologoDelUsuario((int) $usuario['id']);
        if ($propio === null || (int) $cita['odontologo_id'] !== $propio) {
            throw new NoAutorizadoException('Solo puede ver y atender sus propias citas.');
        }
    }
}
