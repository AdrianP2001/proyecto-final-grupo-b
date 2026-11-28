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
}