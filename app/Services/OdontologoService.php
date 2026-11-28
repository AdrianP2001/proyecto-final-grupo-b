<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ValidacionException;
use App\Repositories\OdontologoRepository;

final class OdontologoService
{
    public function __construct(
        private ?OdontologoRepository $odontologos = null
    ) {
        $this->odontologos ??= new OdontologoRepository();
    }

    public function listar(): array
    {
        return $this->odontologos->listar();
    }

    public function guardar(
        string $nombres,
        string $apellidos,
        string $especialidad
    ): int {

        $nombres = trim($nombres);
        $apellidos = trim($apellidos);
        $especialidad = trim($especialidad);

        if ($nombres === '') {
            throw new ValidacionException(
                'Debe ingresar los nombres.'
            );
        }

        if ($apellidos === '') {
            throw new ValidacionException(
                'Debe ingresar los apellidos.'
            );
        }

        if ($especialidad === '') {
            throw new ValidacionException(
                'Debe ingresar la especialidad.'
            );
        }

        return $this->odontologos->crear(
            $nombres,
            $apellidos,
            $especialidad
        );
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->odontologos->buscarPorId($id);
    }

    public function actualizar(
    int $id,
    string $nombres,
    string $apellidos,
    string $especialidad
): void {

    $nombres = trim($nombres);
    $apellidos = trim($apellidos);
    $especialidad = trim($especialidad);

    if ($nombres === '') {
        throw new ValidacionException(
            'Debe ingresar los nombres.'
        );
    }

    if ($apellidos === '') {
        throw new ValidacionException(
            'Debe ingresar los apellidos.'
        );
    }

    if ($especialidad === '') {
        throw new ValidacionException(
            'Debe ingresar la especialidad.'
        );
    }

    $this->odontologos->actualizar(
        $id,
        $nombres,
        $apellidos,
        $especialidad
    );
    }
    
    public function cambiarEstado(
    int $id,
    bool $activo
): void {

    $this->odontologos
        ->cambiarEstado($id, $activo);
}
}