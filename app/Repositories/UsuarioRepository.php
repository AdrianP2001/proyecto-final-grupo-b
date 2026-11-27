<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class UsuarioRepository
{
    /** @return ?array<string,mixed> */
    public function buscarPorNombre(string $nombre): ?array
    {
        $sql = 'SELECT u.id, u.nombre_usuario, u.clave_hash, u.activo, r.nombre AS rol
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
}
