<?php

/**
 * Archivo: app/Controllers/UsuarioController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de RF-03 (gestion de usuarios): listar, crear, editar, cambiar clave, vincular un
 *              odontologo y activar/desactivar. Solo el administrador accede a estas rutas.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Services\UsuarioService;

final class UsuarioController
{
    public function index(): void
    {
        Vista::render('usuarios/index', ['usuarios' => (new UsuarioService())->listar()]);
    }

    public function nuevo(): void
    {
        $service = new UsuarioService();
        Vista::render('usuarios/formulario', [
            'usuario' => null,
            'error' => null,
            'roles' => $service->listarRoles(),
            'odontologos' => $service->odontologosParaVinculo(null),
        ]);
    }

    public function guardar(): void
    {
        $service = new UsuarioService();
        try {
            $service->guardar($_POST);
            Sesion::flash('success', 'Usuario creado correctamente.');
            Vista::redirigir('/usuarios');
        } catch (ValidacionException | ReglaNegocioException $e) {
            Vista::render('usuarios/formulario', [
                'usuario' => $this->datosFormulario(),
                'error' => $e->getMessage(),
                'roles' => $service->listarRoles(),
                'odontologos' => $service->odontologosParaVinculo(null),
            ], 422);
        }
    }

    public function editar(): void
    {
        $service = new UsuarioService();
        $usuario = $service->buscarPorId((int) ($_GET['id'] ?? 0));
        if ($usuario === null) {
            throw new NoEncontradoException('El usuario solicitado no existe.');
        }
        Vista::render('usuarios/formulario', [
            'usuario' => $usuario,
            'error' => null,
            'roles' => $service->listarRoles(),
            'odontologos' => $service->odontologosParaVinculo((int) $usuario['id']),
        ]);
    }

    public function actualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $service = new UsuarioService();
        try {
            $service->actualizar($id, $_POST);
            Sesion::flash('success', 'Usuario actualizado.');
            Vista::redirigir('/usuarios');
        } catch (ValidacionException | ReglaNegocioException | NoEncontradoException $e) {
            $usuario = $this->datosFormulario();
            $usuario['id'] = $id;
            Vista::render('usuarios/formulario', [
                'usuario' => $usuario,
                'error' => $e->getMessage(),
                'roles' => $service->listarRoles(),
                'odontologos' => $service->odontologosParaVinculo($id),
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
            $id = (int) ($_POST['id'] ?? 0);
            if (!$activo && $id === (int) (Sesion::usuario()['id'] ?? 0)) {
                throw new ReglaNegocioException('No puede desactivar su propio usuario.');
            }
            (new UsuarioService())->cambiarEstado($id, $activo);
            Sesion::flash('success', $activo ? 'Usuario activado.' : 'Usuario desactivado.');
        } catch (ReglaNegocioException | NoEncontradoException $e) {
            Sesion::flash('danger', $e->getMessage());
        }
        Vista::redirigir('/usuarios');
    }

    /** @return array<string,mixed> */
    private function datosFormulario(): array
    {
        return [
            'nombre_usuario' => (string) ($_POST['nombre_usuario'] ?? ''),
            'rol_id' => (int) ($_POST['rol_id'] ?? 0),
            'odontologo_id' => (int) ($_POST['odontologo_id'] ?? 0) ?: null,
        ];
    }
}
