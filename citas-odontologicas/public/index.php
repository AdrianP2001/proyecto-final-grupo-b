<?php

/**
 * Archivo: public/index.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Punto de entrada (front controller): autocargador de clases, arranque de sesion, verificacion de
 *              vigencia del usuario, registro de todas las rutas del sistema (M1 a M5) y manejo central de
 *              excepciones y errores.
 */
declare(strict_types=1);

use App\Controllers\AgendaController;
use App\Controllers\AuthController;
use App\Controllers\CitaController;
use App\Controllers\HomeController;
use App\Controllers\HorarioController;
use App\Controllers\OdontologoController;
use App\Controllers\PacienteController;
use App\Controllers\UsuarioController;
use App\Core\Config;
use App\Core\Router;
use App\Core\Sesion;
use App\Core\Vista;
use App\Exceptions\NoAutorizadoException;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\ReglaNegocioException;
use App\Exceptions\ValidacionException;
use App\Services\AuthService;

// Cargador automático: App\Carpeta\Clase -> app/Carpeta/Clase.php
spl_autoload_register(static function (string $clase): void {
    if (str_starts_with($clase, 'App\\')) {
        $ruta = __DIR__ . '/../app/' . str_replace('\\', '/', substr($clase, 4)) . '.php';
        if (is_file($ruta)) {
            require $ruta;
        }
    }
});

date_default_timezone_set(Config::get('timezone'));

function registrarError(Throwable $e): void
{
    $linea = sprintf("[%s] %s: %s en %s:%d\n", date('Y-m-d H:i:s'), $e::class, $e->getMessage(), $e->getFile(), $e->getLine());
    @error_log($linea, 3, Config::get('log_file'));
}

try {
    Sesion::iniciar();

    // En cada petición protegida: el usuario debe seguir activo
    $u = Sesion::usuario();
    if ($u !== null && !(new AuthService())->sigueVigente($u['id'])) {
        Sesion::logout();
        Sesion::iniciar();
    }

    $r = new Router();

    // Sesión (M1 · RF-01 y RF-02)
    $r->agregar('GET',  '/login',  AuthController::class, 'formulario', null);
    $r->agregar('POST', '/login',  AuthController::class, 'ingresar',   null);
    $r->agregar('POST', '/logout', AuthController::class, 'salir');
    $r->agregar('GET',  '/',       HomeController::class, 'inicio');

    // M3 · RF-07 Odontólogos
    $r->agregar('GET',  '/odontologos',           OdontologoController::class, 'listar',    ['administrador']);
    $r->agregar('GET',  '/odontologos/nuevo',     OdontologoController::class, 'nuevo',     ['administrador']);
    $r->agregar('POST', '/odontologos/guardar',    OdontologoController::class, 'guardar',   ['administrador']);
    $r->agregar('GET',  '/odontologos/editar',     OdontologoController::class, 'editar',    ['administrador']);
    $r->agregar('POST', '/odontologos/actualizar', OdontologoController::class, 'actualizar',['administrador']);
    $r->agregar('POST', '/odontologos/activar',    OdontologoController::class, 'activar',   ['administrador']);
    $r->agregar('POST', '/odontologos/desactivar', OdontologoController::class, 'desactivar',['administrador']);

    // M3 · RF-08 Horarios de atención
    $r->agregar('GET',  '/horarios',          HorarioController::class, 'index',   ['administrador']);
    $r->agregar('POST', '/horarios/guardar',  HorarioController::class, 'guardar', ['administrador']);
    $r->agregar('POST', '/horarios/eliminar',  HorarioController::class, 'eliminar',['administrador']);

    // M2 · RF-04 a RF-06 Pacientes
    $r->agregar('GET',  '/pacientes',            PacienteController::class, 'index',     ['administrador', 'recepcionista']);
    $r->agregar('GET',  '/pacientes/nuevo',      PacienteController::class, 'nuevo',     ['administrador', 'recepcionista']);
    $r->agregar('POST', '/pacientes/guardar',   PacienteController::class, 'guardar',   ['administrador', 'recepcionista']);
    $r->agregar('GET',  '/pacientes/editar',    PacienteController::class, 'editar',    ['administrador', 'recepcionista']);
    $r->agregar('POST', '/pacientes/actualizar',PacienteController::class, 'actualizar',['administrador', 'recepcionista']);
    $r->agregar('POST', '/pacientes/activar',   PacienteController::class, 'activar',   ['administrador', 'recepcionista']);
    $r->agregar('POST', '/pacientes/desactivar',PacienteController::class, 'desactivar',['administrador', 'recepcionista']);

    // M1 · RF-03 Gestión de usuarios
    $r->agregar('GET',  '/usuarios',            UsuarioController::class, 'index',     ['administrador']);
    $r->agregar('GET',  '/usuarios/nuevo',      UsuarioController::class, 'nuevo',     ['administrador']);
    $r->agregar('POST', '/usuarios/guardar',   UsuarioController::class, 'guardar',   ['administrador']);
    $r->agregar('GET',  '/usuarios/editar',     UsuarioController::class, 'editar',    ['administrador']);
    $r->agregar('POST', '/usuarios/actualizar', UsuarioController::class, 'actualizar',['administrador']);
    $r->agregar('POST', '/usuarios/activar',    UsuarioController::class, 'activar',   ['administrador']);
    $r->agregar('POST', '/usuarios/desactivar',UsuarioController::class, 'desactivar',['administrador']);

    // M4 · RF-09 a RF-12 Citas
    $r->agregar('GET',  '/citas',                 CitaController::class, 'index',             ['administrador', 'recepcionista']);
    $r->agregar('GET',  '/citas/nuevo',           CitaController::class, 'nuevo',             ['administrador', 'recepcionista']);
    $r->agregar('POST', '/citas/guardar',         CitaController::class, 'guardar',           ['administrador', 'recepcionista']);
    $r->agregar('GET',  '/citas/editar',          CitaController::class, 'editar',            ['administrador', 'recepcionista']);
    $r->agregar('POST', '/citas/actualizar',      CitaController::class, 'actualizar',       ['administrador', 'recepcionista']);
    $r->agregar('GET',  '/citas/cancelar',        CitaController::class, 'cancelar',          ['administrador', 'recepcionista']);
    $r->agregar('POST', '/citas/procesarCancelar',CitaController::class, 'procesarCancelar',['administrador', 'recepcionista']);
    $r->agregar('POST', '/citas/atender',         CitaController::class, 'atender',          ['administrador', 'recepcionista', 'odontologo']);
    $r->agregar('GET',  '/citas/historial',       CitaController::class, 'historial',        ['administrador', 'recepcionista', 'odontologo']);

    // M5 · RF-13 y RF-14 Agenda (calendario y filtros)
    $r->agregar('GET', '/agenda',          AgendaController::class, 'index');
    $r->agregar('GET', '/agenda/eventos',  AgendaController::class, 'eventos');

    $r->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (ValidacionException | ReglaNegocioException | NoAutorizadoException | NoEncontradoException $e) {
    Vista::render('errors/error', [
        'codigo'  => $e::HTTP,
        'mensaje' => $e->getMessage(),
        'errores' => $e->errores(),
    ], $e::HTTP);
} catch (Throwable $e) {
    registrarError($e);
    Vista::render('errors/error', [
        'codigo'  => 500,
        'mensaje' => Config::get('debug') ? $e->getMessage() : 'Ocurrió un error inesperado. Intente nuevamente.',
        'errores' => [],
    ], 500);
}
