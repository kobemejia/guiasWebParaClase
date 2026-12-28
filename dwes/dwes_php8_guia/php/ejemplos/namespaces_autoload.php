<?php
declare(strict_types=1);

/**
 * Ejemplo comentado: Autocarga automática PSR-4 sencilla con spl_autoload_register.
 * Cada vez que PHP encuentra una clase que aún no está cargada en memoria,
 * ejecuta esta función pasándole el nombre completo con su namespace.
 */
spl_autoload_register(function (string $nombreClase): void {
    // Convertimos el separador de namespace "\" en separador de carpetas "/"
    $rutaRelativa = str_replace('\\', DIRECTORY_SEPARATOR, $nombreClase) . '.php';
    $archivo = __DIR__ . '/../ejercicios/videoclub/app/' . $rutaRelativa;

    // Solo requerimos el archivo si realmente existe en disco
    if (is_file($archivo)) {
        require_once $archivo;
    }
});

// Ejemplo de acceso con "use" (alias limpio sin escribir la ruta entera)
use Dwes\ProyectoVideoclub\Dvd;

$pelicula = new Dvd('Origen', 1, 15.0, 'es,en,fr', '16:9');
$pelicula->muestraResumen();
