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
}