<?php
declare(strict_types=1);

/**
 * Ejercicio 226 — 226cuadrado.php
 * Muestra una tabla HTML de $filas x $columnas en la que SOLO las celdas
 * pertenecientes al borde exterior llevan contenido; el interior queda vacío.
 */

$filas    = max(1, (int) ($_POST['filas'] ?? 5));
$columnas = max(1, (int) ($_POST['columnas'] ?? 5));

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;text-align:center'>";

for ($f = 1; $f <= $filas; $f++) {
    echo '<tr>';
    for ($c = 1; $c <= $columnas; $c++) {
        // Condición de borde: primera/última fila O primera/última columna
        $esBorde = ($f === 1 || $f === $filas || $c === 1 || $c === $columnas);
        $contenido = $esBorde ? "({$f},{$c})" : '&nbsp;';
        echo "<td>{$contenido}</td>";
    }
    echo '</tr>';
}

echo '</table>';
