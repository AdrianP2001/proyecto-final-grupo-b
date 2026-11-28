<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\OdontologoController;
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
    $r->agregar('GET',  '/login',  AuthController::class, 'formulario', null);
    $r->agregar('POST', '/login',  AuthController::class, 'ingresar',   null);
    $r->agregar('POST', '/logout', AuthController::class, 'salir');
    $r->agregar('GET',  '/',       HomeController::class, 'inicio');
    $r->agregar(
    'GET',
    '/odontologos',
    OdontologoController::class,
    'listar',
    ['administrador']
);
$r->agregar(
    'GET',
    '/odontologos/nuevo',
    OdontologoController::class,
    'nuevo',
    ['administrador']
);

$r->agregar(
    'POST',
    '/odontologos/guardar',
    OdontologoController::class,
    'guardar',
    ['administrador']
);

$r->agregar(
    'GET',
    '/odontologos/editar',
    OdontologoController::class,
    'editar',
    ['administrador']
);

$r->agregar(
    'POST',
    '/odontologos/actualizar',
    OdontologoController::class,
    'actualizar',
    ['administrador']
);

$r->agregar(
    'POST',
    '/odontologos/activar',
    OdontologoController::class,
    'activar',
    ['administrador']
);

$r->agregar(
    'POST',
    '/odontologos/desactivar',
    OdontologoController::class,
    'desactivar',
    ['administrador']
);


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
