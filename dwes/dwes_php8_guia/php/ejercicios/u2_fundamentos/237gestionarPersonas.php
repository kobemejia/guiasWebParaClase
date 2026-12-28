<?php
declare(strict_types=1);

/**
 * Ejercicio 237 — 237gestionarPersonas.php
 * Muestra una tabla con los datos de varias personas (nombre, altura, email)
 * y destaca a la persona más alta y a la más baja.
 */

// Array bidimensional de arrays asociativos (equivalente a registros de tabla)
$personas = $_POST['personas'] ?? [
    ['nombre' => 'Lucía Pérez',  'altura' => 168, 'email' => 'lucia@ejemplo.es'],
    ['nombre' => 'Carlos Gómez', 'altura' => 191, 'email' => 'carlos@ejemplo.es'],
    ['nombre' => 'Elena Ruiz',   'altura' => 156, 'email' => 'elena@ejemplo.es'],
    ['nombre' => 'Mateo Díaz',   'altura' => 178, 'email' => 'mateo@ejemplo.es'],
];

// Calculamos índices del más alto y el más bajo recorriendo una sola vez
$idxAlto = 0;
$idxBajo = 0;

foreach ($personas as $i => $p) {
    $altura = (int) $p['altura'];
    if ($altura > (int) $personas[$idxAlto]['altura']) {
        $idxAlto = $i;
    }
    if ($altura < (int) $personas[$idxBajo]['altura']) {
        $idxBajo = $i;
    }
}

echo '<table border="1" cellpadding="8" style="border-collapse:collapse">';
echo '<thead><tr><th>Nombre</th><th>Altura (cm)</th><th>Email</th><th>Nota</th></tr></thead><tbody>';

foreach ($personas as $i => $p) {
    $etiqueta = '';
    $estilo   = '';

    if ($i === $idxAlto) {
        $etiqueta = 'Más alto/a';
        $estilo   = 'background:#dbeafe;color:#1e3a8a;font-weight:bold;';
    } elseif ($i === $idxBajo) {
        $etiqueta = 'Más bajo/a';
        $estilo   = 'background:#dcfce7;color:#14532d;font-weight:bold;';
    }

    echo "<tr style='{$estilo}'>";
    echo '<td>' . htmlspecialchars((string) $p['nombre']) . '</td>';
    echo '<td>' . (int) $p['altura'] . '</td>';
    echo '<td>' . htmlspecialchars((string) $p['email']) . '</td>';
    echo "<td>{$etiqueta}</td>";
    echo '</tr>';
}

echo '</tbody></table>';
