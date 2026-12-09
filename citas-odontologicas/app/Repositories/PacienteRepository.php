<?php

/**
 * Archivo: app/Repositories/PacienteRepository.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Acceso a datos de la tabla pacientes: listado con busqueda libre, buscar por id o cedula,
 *              crear, actualizar y cambiar estado (baja logica); consultas preparadas con parametros.
 */
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class PacienteRepository
{
    /** @return array<int,array<string,mixed>> */
    public function listar(string $buscar = ''): array
    {
        $pdo = Database::conexion();
        if ($buscar === '') {
            return $pdo->query('SELECT * FROM pacientes ORDER BY apellidos, nombres')->fetchAll();
        }
        $sql = "SELECT * FROM pacientes
                WHERE identificacion LIKE :b1
                   OR nombres LIKE :b2
                   OR apellidos LIKE :b3
                   OR telefono LIKE :b4
                ORDER BY apellidos, nombres";
        $st = $pdo->prepare($sql);
        $like = '%' . $buscar . '%';
        $st->execute([':b1' => $like, ':b2' => $like, ':b3' => $like, ':b4' => $like]);
        return $st->fetchAll();
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare('SELECT * FROM pacientes WHERE id = :id');
        $st->execute([':id' => $id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    /** @return ?array<string,mixed> */
    public function buscarPorIdentificacion(string $identificacion, ?int $excluirId = null): ?array
    {
        $sql = 'SELECT * FROM pacientes WHERE identificacion = :id';
        $params = [':id' => $identificacion];
        if ($excluirId !== null) {
            $sql .= ' AND id <> :ex';
            $params[':ex'] = $excluirId;
        }
        $st = Database::conexion()->prepare($sql);
        $st->execute($params);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    /** @param array<string,string> $d */
    public function crear(array $d): int
    {
        $st = Database::conexion()->prepare(
            'INSERT INTO pacientes (identificacion, nombres, apellidos, telefono, correo)
             VALUES (:i, :n, :a, :t, :c)'
        );
        $st->execute([
            ':i' => $d['identificacion'],
            ':n' => $d['nombres'],
            ':a' => $d['apellidos'],
            ':t' => $d['telefono'],
            ':c' => $d['correo'] !== '' ? $d['correo'] : null,
        ]);
        return (int) Database::conexion()->lastInsertId();
    }

    /** @param array<string,string> $d */
    public function actualizar(int $id, array $d): void
    {
        $st = Database::conexion()->prepare(
            'UPDATE pacientes
             SET identificacion = :i, nombres = :n, apellidos = :a, telefono = :t, correo = :c
             WHERE id = :id'
        );
        $st->execute([
            ':id' => $id,
            ':i' => $d['identificacion'],
            ':n' => $d['nombres'],
            ':a' => $d['apellidos'],
            ':t' => $d['telefono'],
            ':c' => $d['correo'] !== '' ? $d['correo'] : null,
        ]);
    }

    public function cambiarEstado(int $id, bool $activo): void
    {
        $st = Database::conexion()->prepare('UPDATE pacientes SET activo = :a WHERE id = :id');
        $st->execute([':a' => $activo ? 1 : 0, ':id' => $id]);
    }
}
