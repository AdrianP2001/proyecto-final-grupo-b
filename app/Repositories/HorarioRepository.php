<?php

/**
 * Archivo: app/Repositories/HorarioRepository.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Acceso a datos de la tabla horarios: listar por odontologo, buscar por id, crear, eliminar y
 *              detectar cruces en el mismo dia; las horas se comparan con formato TIME de MySQL.
 */
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class HorarioRepository
{
    /** @return array<int,array<string,mixed>> */
    public function listarPorOdontologo(int $odontologoId): array
    {
        $sql = "SELECT h.id, h.odontologo_id, h.dia_semana, h.hora_inicio, h.hora_fin,
                       o.nombres, o.apellidos
                FROM horarios h
                JOIN odontologos o ON o.id = h.odontologo_id
                WHERE h.odontologo_id = :o
                ORDER BY h.dia_semana, h.hora_inicio";
        $st = Database::conexion()->prepare($sql);
        $st->execute([':o' => $odontologoId]);
        return $st->fetchAll();
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare('SELECT * FROM horarios WHERE id = :id');
        $st->execute([':id' => $id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    public function crear(int $odontologoId, int $dia, string $inicio, string $fin): int
    {
        $st = Database::conexion()->prepare(
            'INSERT INTO horarios (odontologo_id, dia_semana, hora_inicio, hora_fin)
             VALUES (:o, :d, :i, :f)'
        );
        $st->execute([':o' => $odontologoId, ':d' => $dia, ':i' => $inicio, ':f' => $fin]);
        return (int) Database::conexion()->lastInsertId();
    }

    public function eliminar(int $id): void
    {
        $st = Database::conexion()->prepare('DELETE FROM horarios WHERE id = :id');
        $st->execute([':id' => $id]);
    }

    /** Detecta si un nuevo horario se cruza con otro del mismo odontologo y mismo dia. */
    public function cruza(int $odontologoId, int $dia, string $inicio, string $fin, ?int $excluirId): bool
    {
        $sql = 'SELECT COUNT(*) FROM horarios
                WHERE odontologo_id = :o AND dia_semana = :d
                  AND hora_inicio < :fin AND hora_fin > :inicio';
        $params = [':o' => $odontologoId, ':d' => $dia, ':inicio' => $inicio, ':fin' => $fin];
        if ($excluirId !== null) {
            $sql .= ' AND id <> :ex';
            $params[':ex' => $excluirId];
        }
        $st = Database::conexion()->prepare($sql);
        $st->execute($params);
        return (int) $st->fetchColumn() > 0;
    }

    /** @return array<int,array<string,mixed>> franjas del dia indicado (1 = lunes ... 7 = domingo) */
    public function horariosDelDia(int $odontologoId, int $dia): array
    {
        $st = Database::conexion()->prepare(
            'SELECT hora_inicio, hora_fin FROM horarios
             WHERE odontologo_id = :o AND dia_semana = :d
             ORDER BY hora_inicio'
        );
        $st->execute([':o' => $odontologoId, ':d' => $dia]);
        return $st->fetchAll();
    }
}
