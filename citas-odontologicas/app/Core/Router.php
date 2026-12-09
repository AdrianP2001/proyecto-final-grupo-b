<?php

/**
 * Archivo: app/Core/Router.php
 * Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
 * Descripcion: Enrutador: registra rutas (metodo, URL, controlador, accion, roles) y despacha la peticion; exige sesion y permiso por rol, y token CSRF en POST.
 */
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\NoAutorizadoException;
use App\Exceptions\NoEncontradoException;

final class Router
{
    /** @var array<string,array{0:string,1:string,2:?array}> */
    private array $rutas = [];

    /**
     * @param ?array<int,string> $roles null = público; [] = cualquier usuario autenticado
     */
    public function agregar(string $metodo, string $ruta, string $controlador, string $accion, ?array $roles = []): void
    {
        $this->rutas[$metodo . ' ' . $ruta] = [$controlador, $accion, $roles];
    }

    public function despachar(string $metodo, string $uri): void
    {
        $ruta = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';
        $clave = $metodo . ' ' . $ruta;

        if (!isset($this->rutas[$clave])) {
            throw new NoEncontradoException('La página solicitada no existe.');
        }
        [$clase, $accion, $roles] = $this->rutas[$clave];

        if ($roles !== null) {
            $usuario = Sesion::usuario();
            if ($usuario === null) {
                Vista::redirigir('/login');
            }
            if ($roles !== [] && !in_array($usuario['rol'], $roles, true)) {
                throw new NoAutorizadoException('No tiene permiso para esta función.');
            }
        }
        if ($metodo === 'POST') {
            Csrf::verificar();
        }
        (new $clase())->$accion();
    }
}
