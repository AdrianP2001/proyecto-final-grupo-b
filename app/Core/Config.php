<?php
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
