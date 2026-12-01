<?php

/**
 * Archivo: app/Controllers/AgendaController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de M5 Agenda (RF-13 y RF-14): calendario FullCalendar con filtros por odontologo y
 *              estado, y accion JSON con los eventos del rango de fechas que pide el calendario.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Vista;
use App\Repositories\CitaRepository;
use App\Repositories\OdontologoRepository;

final class AgendaController
{
    public function index(): void
    {
        Vista::render('agenda/index', [
            'odontologos' => (new OdontologoRepository())->listar(),
            'fecha' => (string) ($_GET['fecha'] ?? date('Y-m-d')),
            'odontologoId' => (int) ($_GET['odontologo_id'] ?? 0),
            'estado' => (string) ($_GET['estado'] ?? ''),
            'estados' => ['programada' => 'Programada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'],
        ]);
    }

    public function eventos(): void
    {
        $desde = (string) ($_GET['start'] ?? '');
        $hasta = (string) ($_GET['end'] ?? '');
        $filtros = [
            'odontologo_id' => (int) ($_GET['odontologo_id'] ?? 0) ?: null,
            'estado' => (string) ($_GET['estado'] ?? ''),
        ];

        $colores = [
            'programada' => '#0d6efd',
            'atendida' => '#198754',
            'cancelada' => '#dc3542',
        ];

        $eventos = [];
        if ($desde !== '' && $hasta !== '') {
            foreach ((new CitaRepository())->eventosRango($desde, $hasta, $filtros) as $cita) {
                $eventos[] = [
                    'id' => (int) $cita['id'],
                    'title' => $cita['paciente'] . ' · ' . $cita['odontologo'],
                    'start' => $cita['inicio'],
                    'end' => $cita['fin'],
                    'backgroundColor' => $colores[$cita['estado']] ?? '#6c757d',
                    'borderColor' => $colores[$cita['estado']] ?? '#6c757d',
                    'url' => '/citas/historial?id=' . (int) $cita['id'],
                ];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
