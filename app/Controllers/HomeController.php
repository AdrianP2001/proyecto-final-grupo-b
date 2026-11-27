<?php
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
