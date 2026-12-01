<?php

/**
 * Archivo: app/Repositories/UsuarioRepository.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Acceso a datos de la tabla usuarios: buscar por nombre o id, listar con rol y odontologo vinculado,
 *              crear, actualizar, cambiar clave, cambiar estado y vincular con la tabla odontologos; SQL preparado.
 */
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class UsuarioRepository
{
    /** @return ?array<string,mixed> */
    public function buscarPorNombre(string $nombre): ?array
    {
        $sql = 'SELECT u.id, u.nombre_usuario, u.clave_hash, u.activo, u.rol_id, r.nombre AS rol
                FROM usuarios u JOIN roles r ON r.id = u.rol_id
                WHERE u.nombre_usuario = :n';
        $st = Database::conexion()->prepare($sql);
        $st->execute([':n' => $nombre]);
        return $st->fetch() ?: null;
    }

    public function estaActivo(int $id): bool
    {
        $st = Database::conexion()->prepare('SELECT activo FROM usuarios WHERE id = :id');
        $st->execute([':id' => $id]);
        return (bool) $st->fetchColumn();
    }

    public function crear(int $rolId, string $nombre, string $claveHash): int
    {
        $st = Database::conexion()->prepare(
            'INSERT INTO usuarios (rol_id, nombre_usuario, clave_hash) VALUES (:r, :n, :h)'
        );
        $st->execute([':r' => $rolId, ':n' => $nombre, ':h' => $claveHash]);
        return (int) Database::conexion()->lastInsertId();
    }

    public function idRol(string $nombre): ?int
    {
        $st = Database::conexion()->prepare('SELECT id FROM roles WHERE nombre = :n');
        $st->execute([':n' => $nombre]);
        $id = $st->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    /** @return array<int,array<string,mixed>> */
    public function listar(): array
    {
        $sql = 'SELECT u.id, u.nombre_usuario, u.activo, u.rol_id, r.nombre AS rol,
                       o.id AS odontologo_id, o.nombres AS od_nombres, o.apellidos AS od_apellidos
                FROM usuarios u
                JOIN roles r ON r.id = u.rol_id
                LEFT JOIN odontologos o ON o.usuario_id = u.id
                ORDER BY u.id';
        return Database::conexion()->query($sql)->fetchAll();
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare(
            'SELECT u.*, r.nombre AS rol, o.id AS odontologo_id
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             LEFT JOIN odontologos o ON o.usuario_id = u.id
             WHERE u.id = :id'
        );
        $st->execute([':id' => $id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    public function actualizar(int $id, int $rolId, string $nombreUsuario): void
    {
        $st = Database::conexion()->prepare(
            'UPDATE usuarios SET rol_id = :r, nombre_usuario = :n WHERE id = :id'
        );
        $st->execute([':r' => $rolId, ':n' => $nombreUsuario, ':id' => $id]);
    }

    public function actualizarClave(int $id, string $claveHash): void
    {
        $st = Database::conexion()->prepare('UPDATE usuarios SET clave_hash = :h WHERE id = :id');
        $st->execute([':h' => $claveHash, ':id' => $id]);
    }

    public function cambiarEstado(int $id, bool $activo): void
    {
        $st = Database::conexion()->prepare('UPDATE usuarios SET activo = :a WHERE id = :id');
        $st->execute([':a' => $activo ? 1 : 0, ':id' => $id]);
    }

    public function countActivosPorRol(string $nombreRol): int
    {
        $st = Database::conexion()->prepare(
            'SELECT COUNT(*) FROM usuarios u JOIN roles r ON r.id = u.rol_id
             WHERE r.nombre = :r AND u.activo = 1'
        );
        $st->execute([':r' => $nombreRol]);
        return (int) $st->fetchColumn();
    }

    /** @return array<int,array<string,mixed>> */
    public function listarRoles(): array
    {
        return Database::conexion()->query('SELECT id, nombre FROM roles ORDER BY id')->fetchAll();
    }

    /** @return array<int,array<string,mixed>> odontologos sin usuario, mas el vinculado al usuario actual */
    public function odontologosParaVinculo(?int $usuarioId): array
    {
        $sql = 'SELECT id, nombres, apellidos, especialidad, usuario_id
                FROM odontologos
                WHERE usuario_id IS NULL OR usuario_id = :u
                ORDER BY apellidos, nombres';
        $st = Database::conexion()->prepare($sql);
        $st->execute([':u' => $usuarioId ?? 0]);
        return $st->fetchAll();
    }

    public function desvincularOdontologo(int $usuarioId): void
    {
        $st = Database::conexion()->prepare('UPDATE odontologos SET usuario_id = NULL WHERE usuario_id = :u');
        $st->execute([':u' => $usuarioId]);
    }

    public function vincularOdontologo(int $usuarioId, int $odontologoId): void
    {
        $st = Database::conexion()->prepare('UPDATE odontologos SET usuario_id = :u WHERE id = :o');
        $st->execute([':u' => $usuarioId, ':o' => $odontologoId]);
    }
}
