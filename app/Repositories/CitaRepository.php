<?php

/**
 * Archivo: app/Repositories/CitaRepository.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Acceso a datos de las tablas citas e historial_citas: listado con filtros, agendado con bloqueo
 *              FOR UPDATE en transaccion, reprogramacion, cambio de estado, historial por cita y eventos para la agenda.
 */
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CitaRepository
{
    /**
     * @param array<string,mixed> $filtros odontologo_id, paciente_id, estado, desde, hasta
     * @return array<int,array<string,mixed>>
     */
    public function listar(array $filtros): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filtros['odontologo_id'])) {
            $where[] = 'c.odontologo_id = :oid';
            $params[':oid'] = (int) $filtros['odontologo_id'];
        }
        if (!empty($filtros['paciente_id'])) {
            $where[] = 'c.paciente_id = :pid';
            $params[':pid'] = (int) $filtros['paciente_id'];
        }
        if (!empty($filtros['estado'])) {
            $where[] = 'c.estado = :est';
            $params[':est'] = (string) $filtros['estado'];
        }
        if (!empty($filtros['desde'])) {
            $where[] = 'c.inicio >= :desde';
            $params[':desde'] = (string) $filtros['desde'] . ' 00:00:00';
        }
        if (!empty($filtros['hasta'])) {
            $where[] = 'c.fin <= :hasta';
            $params[':hasta'] = (string) $filtros['hasta'] . ' 23:59:59';
        }
        $sql = "SELECT c.*,
                       CONCAT(p.nombres, ' ', p.apellidos) AS paciente,
                       CONCAT(o.nombres, ' ', o.apellidos) AS odontologo,
                       u.nombre_usuario AS usuario_creacion
                FROM citas c
                JOIN pacientes p ON p.id = c.paciente_id
                JOIN odontologos o ON o.id = c.odontologo_id
                JOIN usuarios u ON u.id = c.creada_por
                WHERE " . implode(' AND ', $where) . "
                ORDER BY c.inicio DESC";
        $st = Database::conexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** @return ?array<string,mixed> */
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT c.*,
                       CONCAT(p.nombres, ' ', p.apellidos) AS paciente,
                       CONCAT(o.nombres, ' ', o.apellidos) AS odontologo
                FROM citas c
                JOIN pacientes p ON p.id = c.paciente_id
                JOIN odontologos o ON o.id = c.odontologo_id
                WHERE c.id = :id";
        $st = Database::conexion()->prepare($sql);
        $st->execute([':id' => $id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    /** @param array<string,mixed> $d */
    public function insertar(array $d): int
    {
        $st = Database::conexion()->prepare(
            "INSERT INTO citas (paciente_id, odontologo_id, inicio, fin, estado, motivo, creada_por)
             VALUES (:p, :o, :i, :f, 'programada', :m, :u)"
        );
        $st->execute([
            ':p' => $d['paciente_id'],
            ':o' => $d['odontologo_id'],
            ':i' => $d['inicio'],
            ':f' => $d['fin'],
            ':m' => $d['motivo'],
            ':u' => $d['creada_por'],
        ]);
        return (int) Database::conexion()->lastInsertId();
    }

    public function registrarHistorial(
        int $citaId,
        int $usuarioId,
        string $accion,
        ?string $inicioAnterior,
        ?string $detalle
    ): void {
        $st = Database::conexion()->prepare(
            'INSERT INTO historial_citas (cita_id, usuario_id, accion, inicio_anterior, detalle, fecha)
             VALUES (:c, :u, :a, :ia, :d, NOW())'
        );
        $st->execute([
            ':c' => $citaId,
            ':u' => $usuarioId,
            ':a' => $accion,
            ':ia' => $inicioAnterior,
            ':d' => $detalle,
        ]);
    }

    public function actualizarFechas(int $id, string $inicio, string $fin): void
    {
        $st = Database::conexion()->prepare('UPDATE citas SET inicio = :i, fin = :f WHERE id = :id');
        $st->execute([':i' => $inicio, ':f' => $fin, ':id' => $id]);
    }

    public function cambiarEstado(int $id, string $estado, ?string $motivo): void
    {
        if ($motivo !== null) {
            $st = Database::conexion()->prepare(
                'UPDATE citas SET estado = :e, motivo = :m WHERE id = :id'
            );
            $st->execute([':e' => $estado, ':m' => $motivo, ':id' => $id]);
            return;
        }
        $st = Database::conexion()->prepare('UPDATE citas SET estado = :e WHERE id = :id');
        $st->execute([':e' => $estado, ':id' => $id]);
    }

    /**
     * Bloquea con FOR UPDATE las citas programadas que se cruzan; debe llamarse dentro de una transaccion.
     * @return array<int,int> ids bloqueados
     */
    public function bloquearSolapadas(int $odontologoId, int $pacienteId, string $inicio, string $fin, ?int $excluirId): array
    {
        $ids = [];
        $sql = "SELECT id FROM citas
                WHERE estado = 'programada'
                  AND (:ex IS NULL OR id <> :ex)
                  AND inicio < :fin AND fin > :inicio
                  AND odontologo_id = :o
                FOR UPDATE";
        $st = Database::conexion()->prepare($sql);
        $st->execute([':ex' => $excluirId, ':inicio' => $inicio, ':fin' => $fin, ':o' => $odontologoId]);
        foreach ($st->fetchAll() as $fila) {
            $ids[] = (int) $fila['id'];
        }
        $sqlP = "SELECT id FROM citas
                 WHERE estado = 'programada'
                   AND (:ex IS NULL OR id <> :ex)
                   AND inicio < :fin AND fin > :inicio
                   AND paciente_id = :p
                 FOR UPDATE";
        $stP = Database::conexion()->prepare($sqlP);
        $stP->execute([':ex' => $excluirId, ':inicio' => $inicio, ':fin' => $fin, ':p' => $pacienteId]);
        foreach ($stP->fetchAll() as $fila) {
            $ids[] = (int) $fila['id'];
        }
        return array_unique($ids);
    }

    /** @return array<int,array<string,mixed>> */
    public function historialPorCita(int $citaId): array
    {
        $sql = "SELECT h.*, u.nombre_usuario
                FROM historial_citas h
                JOIN usuarios u ON u.id = h.usuario_id
                WHERE h.cita_id = :c
                ORDER BY h.fecha, h.id";
        $st = Database::conexion()->prepare($sql);
        $st->execute([':c' => $citaId]);
        return $st->fetchAll();
    }

    public function hayFuturasProgramadasPorOdontologo(int $odontologoId): int
    {
        $st = Database::conexion()->prepare(
            "SELECT COUNT(*) FROM citas
             WHERE odontologo_id = :o AND estado = 'programada' AND inicio >= NOW()"
        );
        $st->execute([':o' => $odontologoId]);
        return (int) $st->fetchColumn();
    }

    /** @return array<int,array<string,mixed>> citas del dia con formato para la vista de disponibilidad */
    public function ocupadasEnFecha(int $odontologoId, string $fechaYmd): array
    {
        $st = Database::conexion()->prepare(
            "SELECT inicio, fin FROM citas
             WHERE odontologo_id = :o AND estado = 'programada' AND DATE(inicio) = :f"
        );
        $st->execute([':o' => $odontologoId, ':f' => $fechaYmd]);
        return $st->fetchAll();
    }

    /**
     * @param array<string,mixed> $filtros
     * @return array<int,array<string,mixed>> eventos para FullCalendar
     */
    public function eventosRango(string $desde, string $hasta, array $filtros): array
    {
        $where = ['c.inicio >= :desde', 'c.fin <= :hasta'];
        $params = [':desde' => $desde, ':hasta' => $hasta];
        if (!empty($filtros['odontologo_id'])) {
            $where[] = 'c.odontologo_id = :oid';
            $params[':oid' => (int) $filtros['odontologo_id']];
        }
        if (!empty($filtros['estado'])) {
            $where[] = 'c.estado = :est';
            $params[':est' => (string) $filtros['estado']];
        }
        $sql = "SELECT c.id, c.inicio, c.fin, c.estado, c.motivo,
                       CONCAT(o.nombres, ' ', o.apellidos) AS odontologo,
                       CONCAT(p.nombres, ' ', p.apellidos) AS paciente
                FROM citas c
                JOIN odontologos o ON o.id = c.odontologo_id
                JOIN pacientes p ON p.id = c.paciente_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY c.inicio";
        $st = Database::conexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }
}
