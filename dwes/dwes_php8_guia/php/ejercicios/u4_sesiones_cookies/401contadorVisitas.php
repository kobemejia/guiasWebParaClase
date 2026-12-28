<?php
declare(strict_types=1);

/**
 * Práctica 401 — 401contadorVisitas.php (Cookies)
 * Contador persistente de visitas del navegador usando una cookie llamada "visitas".
 * Permite reiniciar el contador borrando la cookie desde ?reiniciar=1.
 */

if (isset($_GET['reiniciar'])) {
    setcookie('visitas', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: 401contadorVisitas.php');
    exit;
}

// Leemos valor previo; si no existe vale 0 y sumamos la visita actual
$visitas = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] + 1 : 1;

// Guardamos el nuevo contador durante 1 año
setcookie('visitas', (string) $visitas, [
    'expires'  => time() + 60 * 60 * 24 * 365,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

echo $visitas === 1
    ? '<h1>¡Bienvenido por primera vez!</h1>'
    : "<h1>Has visitado esta página <strong>{$visitas}</strong> veces.</h1>";
echo '<p><a href="401contadorVisitas.php">Recargar</a> | <a href="?reiniciar=1">Reiniciar contador</a></p>';
