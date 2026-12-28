<?php
declare(strict_types=1);

/**
 * Ejercicio 207 — 207dinero.php
 * Descomponer una cantidad entera en el mínimo número de billetes
 * (500, 200, 100, 50, 20, 10, 5) y monedas (2, 1) SIN usar condicionales (if/switch).
 */

// Lee ?cantidad=139 (por defecto 139 si no se pasa parámetro)
$cantidadInicial = (int) ($_GET['cantidad'] ?? 139);
$restante = abs($cantidadInicial); // abs() asegura trabajar con magnitud positiva

// Array ordenado de mayor a menor denominación
$denominaciones = [500, 200, 100, 50, 20, 10, 5, 2, 1];

echo "<h2>Descomposición mínima de {$cantidadInicial} €</h2>";
echo '<ul>';

// Recorremos cada valor y usamos división entera (intdiv) y módulo (%) — sin if!
foreach ($denominaciones as $valor) {
    $unidades = intdiv($restante, $valor); // Cociente entero exacto
    $restante = $restante % $valor;        // Resto que queda por repartir

    // Operador ternario compacto solo para texto descriptivo
    $tipo = $valor >= 5 ? 'billete(s)' : 'moneda(s)';
    echo "<li>{$unidades} {$tipo} de <strong>{$valor} €</strong></li>";
}

echo '</ul>';
