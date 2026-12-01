<?php

/**
 * Archivo: app/Controllers/OdontologoController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de RF-07: lista odontologos, muestra el formulario nuevo/editar, guarda, actualiza y
 *              cambia el estado (activo/inactivo). Solo el rol administrador puede usar estas rutas.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Services\OdontologoService;

final class OdontologoController
{
    public function listar(): void
    {
        Vista::render('odontologos/index', [
            'odontologos' => (new OdontologoService())->listar(),
        ]);
    }

    public function nuevo(): void
    {
        Vista::render('odontologos/formulario', ['odontologo' => null, 'error' => null]);
    }

    public function guardar(): void
    {
        try {
            (new OdontologoService())->guardar(
                (string) ($_POST['nombres'] ?? ''),
                (string) ($_POST['apellidos'] ?? ''),
                (string) ($_POST['especialidad'] ?? '')
            );
            Sesion::flash('success', 'Odontólogo registrado correctamente.');
            Vista::redirigir('/odontologos');
        } catch (ValidacionException $e) {
            Vista::render('odontologos/formulario', [
                'odontologo' => $this->datosFormulario(),
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function editar(): void
    {
        $odontologo = (new OdontologoService())->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($odontologo === null) {
            throw new NoEncontradoException('El odontólogo solicitado no existe.');
        }
        Vista::render('odontologos/formulario', ['odontologo' => $odontologo, 'error' => null]);
    }

    public function actualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            (new OdontologoService())->actualizar(
                $id,
                (string) ($_POST['nombres'] ?? ''),
                (string) ($_POST['apellidos'] ?? ''),
                (string) ($_POST['especialidad'] ?? '')
            );
            Sesion::flash('success', 'Datos del odontólogo actualizados.');
            Vista::redirigir('/odontologos');
        } catch (ValidacionException $e) {
            $odontologo = $this->datosFormulario();
            $odontologo['id'] = $id;
            Vista::render('odontologos/formulario', [
                'odontologo' => $odontologo,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function activar(): void
    {
        $this->cambiarEstado(true);
    }

    public function desactivar(): void
    {
        $this->cambiarEstado(false);
    }

    private function cambiarEstado(bool $activo): void
    {
        try {
            (new OdontologoService())->cambiarEstado((int) ($_POST['id'] ?? 0), $activo);
            Sesion::flash('success', $activo ? 'Odontólogo activado.' : 'Odontólogo desactivado.');
        } catch (ReglaNegocioException | NoEncontradoException $e) {
            Sesion::flash('danger', $e->getMessage());
        }
        Vista::redirigir('/odontologos');
    }

    /** @return array<string,string> */
    private function datosFormulario(): array
    {
        return [
            'nombres' => (string) ($_POST['nombres'] ?? ''),
            'apellidos' => (string) ($_POST['apellidos'] ?? ''),
            'especialidad' => (string) ($_POST['especialidad'] ?? ''),
        ];
    }
}
