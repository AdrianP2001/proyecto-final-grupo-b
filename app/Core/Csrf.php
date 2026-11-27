<?php
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\NoAutorizadoException;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function campo(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    public static function verificar(): void
    {
        $enviado = $_POST['csrf'] ?? '';
        if (!is_string($enviado) || !hash_equals(self::token(), $enviado)) {
            throw new NoAutorizadoException('Token de seguridad inválido. Recargue la página.');
        }
    }
}
