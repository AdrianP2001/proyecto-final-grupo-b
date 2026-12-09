<?php

/**
 * Archivo: app/Controllers/HomeController.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Controlador del menu principal que se muestra despues de iniciar sesion.
 */
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Vista;

final class HomeController
{
    public function inicio(): void
    {
        Vista::render('home/inicio');
    }
}
