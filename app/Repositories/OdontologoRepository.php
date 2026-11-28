<?php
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
}