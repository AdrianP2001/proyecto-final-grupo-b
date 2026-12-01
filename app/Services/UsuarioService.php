<?php

/**
 * Archivo: app/Services/UsuarioService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de RF-03 (gestion de usuarios): nombre unico, rol valido, clave de al menos
 *              8 caracteres, proteccion del ultimo administrador activo y vincacion con un registro de odontologo.
 */
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Repositories\UsuarioRepository;

final class UsuarioService
{
    public function __construct(private ?UsuarioRepository $repo = null)
    {
        $this->repo ??= new UsuarioRepository();
    }

    /** @return array<int,array<string,mixed>> */
    public function listar(): array
    {
        return $this->repo->listar();
    }

    /** @return array<int,array<string,mixed>> */
    public function listarRoles(): array
    {
        return $this->repo->listarRoles();
    }

    /** @return array<int,array<string,mixed>> */
    public function odontologosParaVinculo(?int $usuarioId): array
    {
        return $this->repo->odontologosParaVinculo($usuarioId);
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        return $this->repo->buscarPorId($id);
    }

    /** @param array<string,mixed> $d */
    public function guardar(array $d): int
    {
        [$nombre, $rolId, $clave, $odontologoId] = $this->validar($d, null);
        $id = $this->repo->crear($rolId, $nombre, password_hash($clave, PASSWORD_DEFAULT));
        if ($odontologoId !== null) {
            $this->repo->vincularOdontologo($id, $odontologoId);
        }
        return $id;
    }

    /** @param array<string,mixed> $d */
    public function actualizar(int $id, array $d): void
    {
        $actual = $this->repo->buscarPorId($id);
        if ($actual === null) {
            throw new NoEncontradoException('El usuario que intenta editar no existe.');
        }
        [$nombre, $rolId, $clave, $odontologoId] = $this->validar($d, $id);
        $this->repo->actualizar($id, $rolId, $nombre);
        if ($clave !== null && $clave !== '') {
            $this->repo->actualizarClave($id, password_hash($clave, PASSWORD_DEFAULT));
        }
        $this->repo->desvincularOdontologo($id);
        if ($odontologoId !== null) {
            $this->repo->vincularOdontologo($id, $odontologoId);
        }
    }

    public function cambiarEstado(int $id, bool $activo): void
    {
        $actual = $this->repo->buscarPorId($id);
        if ($actual === null) {
            throw new NoEncontradoException('El usuario que intenta cambiar no existe.');
        }
        if (!$activo && $actual['rol'] === 'administrador' && $this->repo->countActivosPorRol('administrador') <= 1) {
            throw new ReglaNegocioException('No se puede desactivar al ultimo administrador activo del sistema.');
        }
        $this->repo->cambiarEstado($id, $activo);
    }

    /**
     * @param array<string,mixed> $d
     * @return array{0:string,1:int,2:string|null,3:int|null}
     */
    private function validar(array $d, ?int $excluirId): array
    {
        $nombre = trim((string) ($d['nombre_usuario'] ?? ''));
        $rolId = (int) ($d['rol_id'] ?? 0);
        $clave = (string) ($d['clave'] ?? '');
        $odontologoId = (int) ($d['odontologo_id'] ?? 0) ?: null;

        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $nombre)) {
            throw new ValidacionException('El nombre de usuario debe tener entre 3 y 50 caracteres (letras, numeros, punto o guion bajo).');
        }
        $existente = $this->repo->buscarPorNombre($nombre);
        if ($existente !== null && (int) $existente['id'] !== $excluirId) {
            throw new ReglaNegocioException('Ese nombre de usuario ya esta registrado.');
        }
        if (!$this->rolExiste($rolId)) {
            throw new ValidacionException('Seleccione un rol valido para el usuario.');
        }
        if ($excluirId === null && strlen($clave) < 8) {
            throw new ValidacionException('La clave debe tener al menos 8 caracteres.');
        }
        if ($excluirId !== null && $clave !== '' && strlen($clave) < 8) {
            throw new ValidacionException('La nueva clave debe tener al menos 8 caracteres. Deje el campo vacio para no cambiarla.');
        }
        return [$nombre, $rolId, $excluirId !== null && $clave === '' ? null : $clave, $odontologoId];
    }

    private function rolExiste(int $rolId): bool
    {
        foreach ($this->repo->listarRoles() as $rol) {
            if ((int) $rol['id'] === $rolId) {
                return true;
            }
        }
        return false;
    }
}
