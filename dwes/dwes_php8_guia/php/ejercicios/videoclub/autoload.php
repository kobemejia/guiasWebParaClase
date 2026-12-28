<?php
declare(strict_types=1);

/**
 * Autocarga PSR-4 para el espacio de nombres Dwes\ProyectoVideoclub.
 */
spl_autoload_register(function (string $clase): void {
    $ruta = __DIR__ . '/app/' . str_replace('\\', DIRECTORY_SEPARATOR, $clase) . '.php';
    if (is_file($ruta)) {
        require_once $ruta;
    }
});
