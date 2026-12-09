<?php

/**
 * Archivo: app/Repositories/OdontologoRepository.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Acceso a datos de la tabla odontologos: listar ordenado, buscar por id, crear, actualizar y cambiar el estado activo; consultas preparadas con parametros; el booleano se envia como 1 o 0.
 */
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class OdontologoRepository
{
    public function listar(): array
    {
        $sql = "
            SELECT *
            FROM odontologos
            ORDER BY apellidos, nombres
        ";

        return Database::conexion()
            ->query($sql)
            ->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare(
            "SELECT * FROM odontologos WHERE id = :id"
        );

        $st->execute([
            ':id' => $id
        ]);

        return $st->fetch() ?: null;
    }

    public function crear(
    string $nombres,
    string $apellidos,
    string $especialidad
): int {

    $st = Database::conexion()->prepare(
        "INSERT INTO odontologos
        (nombres, apellidos, especialidad)
        VALUES
        (:n, :a, :e)"
    );

    $st->execute([
        ':n' => $nombres,
        ':a' => $apellidos,
        ':e' => $especialidad
    ]);

    return (int) Database::conexion()->lastInsertId();
    }

    public function actualizar(
    int $id,
    string $nombres,
    string $apellidos,
    string $especialidad
): void {

    $st = Database::conexion()->prepare(
        "UPDATE odontologos
         SET nombres = :n,
             apellidos = :a,
             especialidad = :e
         WHERE id = :id"
    );

    $st->execute([
        ':id' => $id,
        ':n'  => $nombres,
        ':a'  => $apellidos,
        ':e'  => $especialidad
    ]);
    }

    public function cambiarEstado(
    int $id,
    bool $activo
): void {

    $st = Database::conexion()->prepare(
        "UPDATE odontologos
         SET activo = :activo
         WHERE id = :id"
    );

    $st->execute([
        ':activo' => $activo ? 1 : 0,
        ':id' => $id
    ]);
} 

}