<?php

/**
 * Archivo: app/Controllers/HorarioController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de RF-08: muestra los horarios de un odontologo, registra una franja y la elimina.
 *              Accesible solo al administrador.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\OdontologoRepository;
use App\Services\HorarioService;

final class HorarioController
{
    public function index(): void
    {
        $service = new HorarioService();
        $odontologos = (new OdontologoRepository())->listar();
        $odontologoId = (int) ($_GET['odontologo'] ?? 0);
        if ($odontologoId === 0 && $odontologos !== []) {
            $odontologoId = (int) $odontologos[0]['id'];
        }
        Vista::render('horarios/index', [
            'odontologos' => $odontologos,
            'odontologoId' => $odontologoId,
            'horarios' => $odontologoId > 0 ? $service->listar($odontologoId) : [],
            'dias' => $service->nombresDias(),
            'error' => null,
        ]);
    }

    public function guardar(): void
    {
        $service = new HorarioService();
        try {
            $service->guardar(
                (int) ($_POST['odontologo_id'] ?? 0),
                (int) ($_POST['dia_semana'] ?? 0),
                trim((string) ($_POST['hora_inicio'] ?? '')),
                trim((string) ($_POST['hora_fin'] ?? ''))
            );
            Sesion::flash('success', 'Horario registrado.');
        } catch (ValidacionException | ReglaNegocioException $e) {
            $this->formularioConError($e->getMessage());
            return;
        }
        Vista::redirigir('/horarios?odontologo=' . (int) ($_POST['odontologo_id'] ?? 0));
    }

    public function eliminar(): void
    {
        try {
            (new HorarioService())->eliminar((int) ($_POST['id'] ?? 0));
            Sesion::flash('success', 'Horario eliminado.');
        } catch (NoEncontradoException | ReglaNegocioException $e) {
            Sesion::flash('danger', $e->getMessage());
        }
        Vista::redirigir('/horarios?odontologo=' . (int) ($_POST['odontologo_id'] ?? 0));
    }

    private function formularioConError(string $error): void
    {
        $service = new HorarioService();
        $odontologos = (new OdontologoRepository())->listar();
        $odontologoId = (int) ($_POST['odontologo_id'] ?? 0);
        Vista::render('horarios/index', [
            'odontologos' => $odontologos,
            'odontologoId' => $odontologoId,
            'horarios' => $odontologoId > 0 ? $service->listar($odontologoId) : [],
            'dias' => $service->nombresDias(),
            'error' => $error,
        ], 422);
    }
}
