<?php

/**
 * Archivo: bin/crear_usuarios_demo.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Script de consola: crea los usuarios de demostracion (admin, recepcion, odontologo1) con la clave DEMO_PASS del archivo .env.
 */
declare(strict_types=1);

/**
 * Crea los usuarios de demostración (uso desde la línea de comandos):
 *   docker compose exec web php bin/crear_usuarios_demo.php
 * La clave sale de la variable DEMO_PASS (archivo .env).
 */
spl_autoload_register(static function (string $clase): void {
    if (str_starts_with($clase, 'App\\')) {
        $ruta = __DIR__ . '/../app/' . str_replace('\\', '/', substr($clase, 4)) . '.php';
        if (is_file($ruta)) {
            require $ruta;
        }
    }
});

use App\Repositories\UsuarioRepository;

$clave = getenv('DEMO_PASS') ?: '';
if (strlen($clave) < 8) {
    fwrite(STDERR, "Defina DEMO_PASS (mínimo 8 caracteres) en el archivo .env\n");
    exit(1);
}

$repo = new UsuarioRepository();
$demo = ['admin' => 'administrador', 'recepcion' => 'recepcionista', 'odontologo1' => 'odontologo'];

foreach ($demo as $nombre => $rol) {
    if ($repo->buscarPorNombre($nombre) !== null) {
        echo "Ya existe: $nombre\n";
        continue;
    }
    $rolId = $repo->idRol($rol);
    if ($rolId === null) {
        fwrite(STDERR, "No existe el rol $rol. ¿Se ejecutó el script SQL?\n");
        exit(1);
    }
    $repo->crear($rolId, $nombre, password_hash($clave, PASSWORD_DEFAULT));
    echo "Creado: $nombre ($rol)\n";
}
