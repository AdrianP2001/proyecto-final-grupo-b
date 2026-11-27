<?php
declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class NoAutorizadoException extends RuntimeException
{
    public const HTTP = 403;

    /** @param array<string,string> $errores mensajes por campo */
    public function __construct(string $message = '', private array $errores = [])
    {
        parent::__construct($message);
    }

    /** @return array<string,string> */
    public function errores(): array
    {
        return $this->errores;
    }
}
