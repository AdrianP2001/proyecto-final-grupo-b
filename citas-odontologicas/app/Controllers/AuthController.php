<?php

/**
 * Archivo: app/Controllers/AuthController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador de seguridad (CU-01): muestra el formulario de ingreso, procesa las credenciales y cierra la sesion.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\ValidacionException;
use App\Services\AuthService;

final class AuthController
{
    public function formulario(): void
    {
        if (Sesion::usuario() !== null) {
            Vista::redirigir('/');
        }
        Vista::render('auth/login', ['error' => null, 'nombre' => '']);
    }

    public function ingresar(): void
    {
        $nombre = (string) ($_POST['usuario'] ?? '');
        try {
            $u = (new AuthService())->autenticar($nombre, (string) ($_POST['clave'] ?? ''));
            Sesion::login($u);
            Vista::redirigir('/');
        } catch (ValidacionException $e) {
            Vista::render('auth/login', ['error' => $e->getMessage(), 'nombre' => $nombre], 422);
        }
    }

    public function salir(): void
    {
        Sesion::logout();
        Vista::redirigir('/login');
    }
}
