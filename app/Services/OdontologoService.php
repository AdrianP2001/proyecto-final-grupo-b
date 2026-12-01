<?php

/**
 * Archivo: app/Services/OdontologoService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de RF-07 (odontologos): nombres, apellidos y especialidad obligatorios,
 *              y la baja logica bloqueada cuando existen citas programadas futuras del odontologo.
 */
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\CitaRepository;
use App\Repositories\OdontologoRepository;

final class OdontologoService
{
    public function __construct(
        private ?OdontologoRepository $odontologos = null,
        private ?CitaRepository $citas = null
    ) {
        $this->odontologos ??= new OdontologoRepository();
        $this->citas ??= new CitaRepository();
    }

    /** @return array<int,array<string,mixed>> */
    public function listar(): array
    {
        return $this->odontologos->listar();
    }

    public function guardar(string $nombres, string $apellidos, string $especialidad): int
    {
        $datos = $this->validar($nombres, $apellidos, $especialidad);
        return $this->odontologos->crear($datos['nombres'], $datos['apellidos'], $datos['especialidad']);
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        return $this->odontologos->buscarPorId($id);
    }

    public function actualizar(int $id, string $nombres, string $apellidos, string $especialidad): void
    {
        if ($this->odontologos->buscarPorId($id) === null) {
            throw new NoEncontradoException('El odontologo que intenta editar no existe.');
        }
        $datos = $this->validar($nombres, $apellidos, $especialidad);
        $this->odontologos->actualizar($id, $datos['nombres'], $datos['apellidos'], $datos['especialidad']);
    }

    public function cambiarEstado(int $id, bool $activo): void
    {
        $od = $this->odontologos->buscarPorId($id);
        if ($od === null) {
            throw new NoEncontradoException('El odontologo que intenta cambiar no existe.');
        }
        if (!$activo && $this->citas->hayFuturasProgramadasPorOdontologo($id) > 0) {
            throw new ReglaNegocioException('No se puede desactivar: el odontologo tiene citas programadas futuras.');
        }
        $this->odontologos->cambiarEstado($id, $activo);
    }

    /** @return array{nombres:string,apellidos:string,especialidad:string} */
    private function validar(string $nombres, string $apellidos, string $especialidad): array
    {
        $nombres = trim($nombres);
        $apellidos = trim($apellidos);
        $especialidad = trim($especialidad);

        if (mb_strlen($nombres) < 2 || mb_strlen($nombres) > 80) {
            throw new ValidacionException('Los nombres deben tener entre 2 y 80 caracteres.');
        }
        if (mb_strlen($apellidos) < 2 || mb_strlen($apellidos) > 80) {
            throw new ValidacionException('Los apellidos deben tener entre 2 y 80 caracteres.');
        }
        if ($especialidad === '' || mb_strlen($especialidad) > 80) {
            throw new ValidacionException('La especialidad es obligatoria y debe tener maximo 80 caracteres.');
        }
        return compact('nombres', 'apellidos', 'especialidad');
    }
}
