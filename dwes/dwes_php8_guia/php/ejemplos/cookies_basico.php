<?php
declare(strict_types=1);

/**
 * Ejemplo comentado: Ciclo de vida completo de una cookie en PHP 8.
 * IMPORTANTE: setcookie() modifica la cabecera HTTP "Set-Cookie", por lo que
 * DEBE ejecutarse antes de imprimir cualquier salida HTML, espacio o echo.
 */

// 1) BORRAR cookie: se vuelve a enviar con expiración en el pasado
if (isset($_GET['accion']) && $_GET['accion'] === 'borrar') {
    setcookie('idioma', '', [
        'expires'  => time() - 3600, // Hace 1 hora -> el navegador la elimina
        'path'     => '/',           // Debe coincidir con el path original
        'httponly' => true,          // No accesible desde JavaScript (mitiga XSS)
        'samesite' => 'Lax',         // Protege parcialmente frente a CSRF
    ]);
    // Redirigimos para que $_COOKIE ya no contenga la cookie en la nueva petición
    header('Location: cookies_basico.php');
    exit;
}

// 2) CREAR o ACTUALIZAR cookie desde parámetro GET (?idioma=es|en|fr)
if (isset($_GET['idioma'])) {
    $permitidos = ['es', 'en', 'fr'];
    $elegido = in_array($_GET['idioma'], $permitidos, true) ? $_GET['idioma'] : 'es';

    // PHP 7.3+ admite un array de opciones (mucho más legible y seguro)
    setcookie('idioma', $elegido, [
        'expires'  => time() + 60 * 60 * 24 * 30, // Expira en 30 días
        'path'     => '/',                        // Disponible en todo el dominio
        'secure'   => isset($_SERVER['HTTPS']),   // Solo HTTPS si está activo
        'httponly' => true,                       // Bloquea document.cookie en JS
        'samesite' => 'Lax',                      // Envío seguro en navegación normal
    ]);

    // OJO: setcookie() NO actualiza $_COOKIE en esta misma ejecución;
    // por eso redirigimos o guardamos en una variable local temporal.
    header('Location: cookies_basico.php');
    exit;
}

// 3) LEER cookie existente (usando fusión nula ?? si aún no existe)
$idiomaActual = $_COOKIE['idioma'] ?? 'es';
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Cookies en PHP 8</title></head>
<body>
  <h1>Idioma actual: <?= htmlspecialchars($idiomaActual) ?></h1>
  <p>
    <a href="?idioma=es">Español</a> |
    <a href="?idioma=en">English</a> |
    <a href="?idioma=fr">Français</a> |
    <a href="?accion=borrar">Borrar cookie</a>
  </p>
</body>
</html>
