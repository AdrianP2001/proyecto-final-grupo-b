<?php

/**
 * Archivo: app/Controllers/PacienteController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de M2 Pacientes (RF-04 a RF-06): listado con busqueda, registro, edicion y
 *              activar/desactivar. Roles permitidos: administrador y recepcionista.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Services\PacienteService;

final class PacienteController
{
    public function index(): void
    {
        $buscar = trim((string) ($_GET['q'] ?? ''));
        Vista::render('pacientes/index', [
            'pacientes' => (new PacienteService())->listar($buscar),
            'buscar' => $buscar,
        ]);
    }

    public function nuevo(): void
    {
        Vista::render('pacientes/formulario', ['paciente' => null, 'error' => null]);
    }

    public function guardar(): void
    {
        try {
            (new PacienteService())->guardar($_POST);
            Sesion::flash('success', 'Paciente registrado correctamente.');
            Vista::redirigir('/pacientes');
        } catch (ValidacionException | ReglaNegocioException $e) {
            Vista::render('pacientes/formulario', [
                'paciente' => $this->datosFormulario(),
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function editar(): void
    {
        $paciente = (new PacienteService())->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($paciente === null) {
            throw new NoEncontradoException('El paciente solicitado no existe.');
        }
        Vista::render('pacientes/formulario', ['paciente' => $paciente, 'error' => null]);
    }

    public function actualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            (new PacienteService())->actualizar($id, $_POST);
            Sesion::flash('success', 'Datos del paciente actualizados.');
            Vista::redirigir('/pacientes');
        } catch (ValidacionException | ReglaNegocioException | NoEncontradoException $e) {
            $paciente = $this->datosFormulario();
            $paciente['id'] = $id;
            Vista::render('pacientes/formulario', [
                'paciente' => $paciente,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function desactivar(): void
    {
        $this->cambiarEstado(false);
    }

    public function activar(): void
    {
        $this->cambiarEstado(true);
    }

    private function cambiarEstado(bool $activo): void
    {
        try {
            (new PacienteService())->cambiarEstado((int) ($_POST['id'] ?? 0), $activo);
            Sesion::flash('success', $activo ? 'Paciente activado.' : 'Paciente desactivado.');
        } catch (ReglaNegocioException | NoEncontradoException $e) {
            Sesion::flash('danger', $e->getMessage());
        }
        Vista::redirigir('/pacientes');
    }

    /** @return array<string,string> */
    private function datosFormulario(): array
    {
        $campos = ['identificacion', 'nombres', 'apellidos', 'telefono', 'correo'];
        $datos = [];
        foreach ($campos as $campo) {
            $datos[$campo] = (string) ($_POST[$campo] ?? '');
        }
        return $datos;
    }
}
