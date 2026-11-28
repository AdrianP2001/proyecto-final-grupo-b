<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Vista;
use App\Services\OdontologoService;

final class OdontologoController
{
    public function listar(): void
    {
        $odontologos = (new OdontologoService())->listar();

        Vista::render(
            'odontologos/index',
            [
                'odontologos' => $odontologos
            ]
        );
    }

    public function nuevo(): void
{
    Vista::render(
        'odontologos/formulario',
        [
            'odontologo' => null,
            'error' => null
        ]
    );
}

public function guardar(): void
{
    try {

        (new OdontologoService())->guardar(
            (string)($_POST['nombres'] ?? ''),
            (string)($_POST['apellidos'] ?? ''),
            (string)($_POST['especialidad'] ?? '')
        );

        Vista::redirigir('/odontologos');

    } catch (\Throwable $e) {

        Vista::render(
            'odontologos/formulario',
            [
                'odontologo' => null,
                'error' => $e->getMessage()
            ],
            422
        );
    }
}

public function editar(): void
{
    $id = (int)($_GET['id'] ?? 0);

    $odontologo = (new OdontologoService())
        ->buscarPorId($id);

    Vista::render(
        'odontologos/formulario',
        [
            'odontologo' => $odontologo,
            'error' => null
        ]
    );
}

public function actualizar(): void
{
    try {

        (new OdontologoService())->actualizar(
            (int)$_POST['id'],
            (string)$_POST['nombres'],
            (string)$_POST['apellidos'],
            (string)$_POST['especialidad']
        );

        Vista::redirigir('/odontologos');

    } catch (\Throwable $e) {

        Vista::render(
            'odontologos/formulario',
            [
                'odontologo' => null,
                'error' => $e->getMessage()
            ]
        );
    }
    }
    public function activar(): void
{
    (new OdontologoService())
        ->cambiarEstado(
            (int)$_POST['id'],
            true
        );

    Vista::redirigir('/odontologos');
}

public function desactivar(): void
{
    (new OdontologoService())
        ->cambiarEstado(
            (int)$_POST['id'],
            false
        );

    Vista::redirigir('/odontologos');
    }
}