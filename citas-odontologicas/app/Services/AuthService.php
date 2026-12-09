<?php

/**
 * Archivo: app/Services/AuthService.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Reglas de negocio de autenticacion: valida campos vacios, comprueba el hash con password_verify, rechaza usuarios inactivos y no revela si el usuario existe.
 */
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ValidacionException;
use App\Repositories\UsuarioRepository;

final class AuthService
{
    public function __construct(private ?UsuarioRepository $usuarios = null)
    {
        $this->usuarios ??= new UsuarioRepository();
    }

    /**
     * CU-01: valida credenciales. El mensaje no revela cuál dato falló.
     * @return array<string,mixed> usuario con su rol
     */
    public function autenticar(string $nombre, string $clave): array
    {
        $nombre = trim($nombre);
        if ($nombre === '' || $clave === '') {
            throw new ValidacionException('Ingrese usuario y clave.');
        }

        $u = $this->usuarios->buscarPorNombre($nombre);
        // Si el usuario no existe se calcula igual un hash, para no delatarlo por el tiempo de respuesta
        $hash = $u['clave_hash'] ?? password_hash('sin-usuario', PASSWORD_DEFAULT);

        if (!password_verify($clave, $hash) || $u === null || !(bool) $u['activo']) {
            throw new ValidacionException('Usuario o clave incorrectos.');
        }
        return $u;
    }

    public function sigueVigente(int $usuarioId): bool
    {
        return $this->usuarios->estaActivo($usuarioId);
    }
}
