<?php

/**
 * Archivo: app/Services/PacienteService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de M2 Pacientes (RF-04 a RF-06): cedula unica de 10 digitos, nombres y apellidos
 *              obligatorios, telefono y correo con formato valido, y baja logica (desactivar sin borrar).
 */
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\CitaRepository;
use App\Repositories\PacienteRepository;

final class PacienteService
{
    public function __construct(
        private ?PacienteRepository $repo = null,
        private ?CitaRepository $citas = null
    ) {
        $this->repo ??= new PacienteRepository();
        $this->citas ??= new CitaRepository();
    }

    /** @return array<int,array<string,mixed>> */
    public function listar(string $buscar = ''): array
    {
        return $this->repo->listar(trim($buscar));
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        return $this->repo->buscarPorId($id);
    }

    /** @param array<string,mixed> $d */
    public function guardar(array $d): int
    {
        $datos = $this->validar($d, null);
        return $this->repo->crear($datos);
    }

    /** @param array<string,mixed> $d */
    public function actualizar(int $id, array $d): void
    {
        if ($this->repo->buscarPorId($id) === null) {
            throw new NoEncontradoException('El paciente que intenta editar no existe.');
        }
        $datos = $this->validar($d, $id);
        $this->repo->actualizar($id, $datos);
    }

    public function cambiarEstado(int $id, bool $activo): void
    {
        if ($this->repo->buscarPorId($id) === null) {
            throw new NoEncontradoException('El paciente que intenta cambiar no existe.');
        }
        // No se puede desactivar a un paciente que tiene citas programadas por atender.
        if (!$activo && $this->citas->hayFuturasProgramadasPorPaciente($id) > 0) {
            throw new ReglaNegocioException('No se puede desactivar: el paciente tiene citas programadas. Cancelelas primero.');
        }
        $this->repo->cambiarEstado($id, $activo);
    }

    /**
     * @param array<string,mixed> $d
     * @return array<string,string> datos limpios
     */
    private function validar(array $d, ?int $excluirId): array
    {
        $identificacion = trim((string) ($d['identificacion'] ?? ''));
        $nombres = trim((string) ($d['nombres'] ?? ''));
        $apellidos = trim((string) ($d['apellidos'] ?? ''));
        $telefono = trim((string) ($d['telefono'] ?? ''));
        $correo = trim((string) ($d['correo'] ?? ''));

        if (!preg_match('/^[0-9]{10}$/', $identificacion)) {
            throw new ValidacionException('La identificacion (cedula) debe tener 10 digitos numericos.');
        }
        if ($this->repo->buscarPorIdentificacion($identificacion, $excluirId) !== null) {
            throw new ReglaNegocioException('Ya existe un paciente con esa identificacion.');
        }
        if (mb_strlen($nombres) < 2 || mb_strlen($nombres) > 80) {
            throw new ValidacionException('Los nombres deben tener entre 2 y 80 caracteres.');
        }
        if (mb_strlen($apellidos) < 2 || mb_strlen($apellidos) > 80) {
            throw new ValidacionException('Los apellidos deben tener entre 2 y 80 caracteres.');
        }
        if (!preg_match('/^[0-9+()\-\s]{7,15}$/', $telefono)) {
            throw new ValidacionException('El telefono debe tener entre 7 y 15 caracteres (numeros, espacios, guiones, parentesis o +).');
        }
        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new ValidacionException('El correo no tiene un formato valido (ejemplo: nombre@correo.com).');
        }
        return compact('identificacion', 'nombres', 'apellidos', 'telefono', 'correo');
    }
}
