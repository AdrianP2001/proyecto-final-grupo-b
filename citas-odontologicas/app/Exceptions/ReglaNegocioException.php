<?php

/**
 * Archivo: app/Exceptions/ReglaNegocioException.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Excepcion HTTP 409: se viola una regla de negocio del sistema.
 */
declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class ReglaNegocioException extends RuntimeException
{
    public const HTTP = 409;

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
