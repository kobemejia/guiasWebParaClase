<?php
declare(strict_types=1);

/**
 * Ejercicio 206 — 206anyos.php
 * Tras leer la edad via URL (?edad=33), mostrar qué edad tendrá dentro de 10 años
 * y qué edad tenía hace 10 años, junto con el año en cada caso y el año de jubilación (67).
 */

// Comprobamos y saneamos el parámetro GET ?edad=...
$edad = isset($_GET['edad']) ? (int) $_GET['edad'] : 0;

if ($edad <= 0) {
    echo '<p>Indica una edad válida por URL, por ejemplo: <code>206anyos.php?edad=33</code></p>';
    exit;
}

// date("Y") devuelve el año actual con 4 dígitos (cadena) -> lo pasamos a int
$anyoActual = (int) date('Y');

$edadMas10   = $edad + 10;
$anyoMas10   = $anyoActual + 10;

$edadMenos10 = $edad - 10;
$anyoMenos10 = $anyoActual - 10;

// Años que faltan (o han pasado) para cumplir 67 años
$anyoJubilacion = $anyoActual + (67 - $edad);

echo "<h2>Cálculo de años (edad actual: {$edad})</h2>";
echo "<ul>";
echo "<li>Dentro de 10 años ({$anyoMas10}) tendrás <strong>{$edadMas10}</strong> años.</li>";
echo "<li>Hace 10 años ({$anyoMenos10}) tenías <strong>{$edadMenos10}</strong> años.</li>";
echo "<li>Te jubilarás (a los 67) en el año <strong>{$anyoJubilacion}</strong>.</li>";
echo "</ul>";
