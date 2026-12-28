<?php
declare(strict_types=1);

/**
 * Ejercicio 227 — 227equis.php
 * Rellena únicamente las dos diagonales de una matriz cuadrada N x N:
 *  - Diagonal principal: fila === columna
 *  - Diagonal secundaria: fila + columna === N + 1 (indexando desde 1)
 */

$n = max(1, (int) ($_POST['tam'] ?? 5));

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;text-align:center'>";

for ($f = 1; $f <= $n; $f++) {
    echo '<tr>';
    for ($c = 1; $c <= $n; $c++) {
        $esDiagonalPrincipal  = ($f === $c);
        $esDiagonalSecundaria = ($f + $c === $n + 1);

        $contenido = ($esDiagonalPrincipal || $esDiagonalSecundaria) ? "({$f},{$c})" : '&nbsp;';
        echo "<td>{$contenido}</td>";
    }
    echo '</tr>';
}

echo '</table>';
