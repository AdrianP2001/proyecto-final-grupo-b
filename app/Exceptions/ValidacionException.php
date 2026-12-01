<?php

/**
 * Archivo: app/Exceptions/ValidacionException.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Excepcion HTTP 422: los datos del formulario no son validos; lleva mensajes por campo.
 */
declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class ValidacionException extends RuntimeException
{
    public const HTTP = 422;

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
