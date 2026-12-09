<?php

/**
 * Archivo: app/Core/Config.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Carga unica de la configuracion desde config/config.php; lee los valores de las variables de entorno (.env).
 */
declare(strict_types=1);

namespace App\Core;

final class Config
{
    private static ?array $datos = null;

    public static function get(string $clave): mixed
    {
        self::$datos ??= require __DIR__ . '/../../config/config.php';
        return self::$datos[$clave] ?? null;
    }
}
