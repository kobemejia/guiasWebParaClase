<?php
declare(strict_types=1);

/**
 * Ejercicio 238 — 238tablaDistintos.php
 * Rellena un array bidimensional de 6 filas x 9 columnas con enteros aleatorios
 * únicos entre 100 y 999 (sin repetir ninguno).
 * Pinta:
 *  - Columna del MÁXIMO en azul
 *  - Fila del MÍNIMO en verde
 *  - Resto en negro
 */

$filas = 6;
$cols  = 9;
$usados = []; // Diccionario hash O(1) para comprobar duplicados al instante
$tabla  = [];

$maxVal = PHP_INT_MIN;
$colMax = 0;
$minVal = PHP_INT_MAX;
$filaMin = 0;

for ($f = 0; $f < $filas; $f++) {
    for ($c = 0; $c < $cols; $c++) {
        // mt_rand() es más rápido que rand(); repetimos solo si ya salió
        do {
            $num = mt_rand(100, 999);
        } while (isset($usados[$num]));

        $usados[$num] = true;
        $tabla[$f][$c] = $num;

        if ($num > $maxVal) {
            $maxVal = $num;
            $colMax = $c;
        }
        if ($num < $minVal) {
            $minVal = $num;
            $filaMin = $f;
        }
    }
}

echo "<p>Máximo: <strong style='color:blue'>{$maxVal}</strong> (columna {$colMax}) | ";
echo "Mínimo: <strong style='color:green'>{$minVal}</strong> (fila {$filaMin})</p>";

echo '<table border="1" cellpadding="7" style="border-collapse:collapse;font-family:monospace">';
for ($f = 0; $f < $filas; $f++) {
    echo '<tr>';
    for ($c = 0; $c < $cols; $c++) {
        // Priorizamos azul para columna del máximo y verde para fila del mínimo
        $color = 'black';
        if ($f === $filaMin) {
            $color = 'green';
        }
        if ($c === $colMax) {
            $color = 'blue';
        }
        echo "<td style='color:{$color};font-weight:" . ($color === 'black' ? 'normal' : 'bold') . "'>{$tabla[$f][$c]}</td>";
    }
    echo '</tr>';
}
echo '</table>';
