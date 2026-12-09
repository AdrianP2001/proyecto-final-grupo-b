<?php

/**
 * Archivo: app/Controllers/AgendaController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de M5 Agenda (RF-13 y RF-14): calendario FullCalendar con filtros por odontologo y
 *              estado, y accion JSON con los eventos del rango de fechas que pide el calendario.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoAutorizadoException;
use App\Repositories\CitaRepository;
use App\Repositories\OdontologoRepository;

final class AgendaController
{
    public function index(): void
    {
        // Un odontologo solo ve su propia agenda; los demas roles ven todas.
        $propio = $this->soloOdontologo();
        $odontologos = (new OdontologoRepository())->listar();
        if ($propio !== null) {
            $odontologos = array_values(array_filter($odontologos, static fn (array $o): bool => (int) $o['id'] === $propio));
        }

        Vista::render('agenda/index', [
            'odontologos' => $odontologos,
            'fecha' => (string) ($_GET['fecha'] ?? date('Y-m-d')),
            'odontologoId' => $propio ?? (int) ($_GET['odontologo_id'] ?? 0),
            'estado' => (string) ($_GET['estado'] ?? ''),
            'estados' => ['programada' => 'Programada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'],
        ]);
    }

    public function eventos(): void
    {
        # FullCalendar envia el rango en ISO-8601 UTC; la base guarda hora local de Guayaquil (-05:00)
        $desde = $this->isoLocal((string) ($_GET['start'] ?? ''));
        $hasta = $this->isoLocal((string) ($_GET['end'] ?? ''));
        // Si es odontologo, el filtro se fuerza a su propio id sin importar lo que envie el navegador.
        $filtros = [
            'odontologo_id' => $this->soloOdontologo() ?? ((int) ($_GET['odontologo_id'] ?? 0) ?: null),
            'estado' => (string) ($_GET['estado'] ?? ''),
        ];

        $colores = [
            'programada' => '#0d6efd',
            'atendida' => '#198754',
            'cancelada' => '#dc3542',
        ];

        $eventos = [];
        if ($desde !== null && $hasta !== null) {
            foreach ((new CitaRepository())->eventosRango($desde, $hasta, $filtros) as $cita) {
                $eventos[] = [
                    'id' => (int) $cita['id'],
                    'title' => $cita['paciente'] . ' · ' . $cita['odontologo'],
                    'start' => str_replace(' ', 'T', $cita['inicio']),
                    'end' => str_replace(' ', 'T', $cita['fin']),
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

    /** Convierte un ISO-8601 UTC del calendario (con o sin milisegundos) a DATETIME local para MySQL. */
    private function isoLocal(string $iso): ?string
    {
        if ($iso === '') {
            return null;
        }
        try {
            $iso = (string) preg_replace('/\.\d+/', '', $iso);
            $dt = new \DateTime($iso);
            $dt->setTimezone(new \DateTimeZone('America/Guayaquil'));
            return $dt->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Para el rol odontologo devuelve el id de su odontologo; para los demas roles, null (sin restriccion).
     *
     * @throws NoAutorizadoException si es odontologo pero su usuario no esta vinculado a una ficha
     */
    private function soloOdontologo(): ?int
    {
        $usuario = Sesion::usuario();
        if (($usuario['rol'] ?? '') !== 'odontologo') {
            return null;
        }
        $id = (new CitaRepository())->odontologoDeUsuario((int) $usuario['id']);
        if ($id === null) {
            throw new NoAutorizadoException('Su usuario no esta vinculado a un odontologo. Pida al administrador que lo vincule en Usuarios.');
        }
        return $id;
    }
}
