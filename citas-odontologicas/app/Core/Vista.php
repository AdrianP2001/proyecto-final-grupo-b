<?php

/**
 * Archivo: app/Core/Vista.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Capa de presentacion: escapa texto con htmlspecialchars (Vista::e), renderiza una vista dentro del layout base y ejecuta redirecciones HTTP.
 */
declare(strict_types=1);

namespace App\Core;

final class Vista
{
    /** Escapa texto para HTML. */
    public static function e(mixed $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** @param array<string,mixed> $datos */
    public static function render(string $vista, array $datos = [], int $codigo = 200): void
    {
        http_response_code($codigo);
        extract($datos, EXTR_SKIP);
        $usuario = Sesion::usuario();
        $flash   = Sesion::tomarFlash();
        ob_start();
        require __DIR__ . '/../Views/' . $vista . '.php';
        $contenido = ob_get_clean();
        require __DIR__ . '/../Views/layout/base.php';
    }

    public static function redirigir(string $ruta): never
    {
        header('Location: ' . $ruta);
        exit;
    }
}
