<?php
declare(strict_types=1);

/**
 * Ejercicio 228 — 228cuadradoMultiplicar.php
 * Tabla pitagórica de multiplicar del 0 al 10 con encabezados de fila y columna.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>228 · Cuadrado de Multiplicar</title>
  <style>
    table { border-collapse: collapse; font-family: sans-serif; }
    th, td { border: 1px solid #334155; padding: 6px 10px; text-align: center; }
    thead th { background: #1d4ed8; color: #fff; }       /* Encabezado columnas */
    tbody th { background: #ea580c; color: #fff; }       /* Encabezado filas */
    th.esquina { background: #0f172a; color: #38bdf8; }  /* Celda esquina (x) */
  </style>
</head>
<body>
  <table>
    <thead>
      <tr>
        <th class="esquina">x</th>
        <?php for ($col = 0; $col <= 10; $col++): ?>
          <th><?= $col ?></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php for ($fila = 0; $fila <= 10; $fila++): ?>
        <tr>
          <th><?= $fila ?></th>
          <?php for ($col = 0; $col <= 10; $col++): ?>
            <td><?= $fila * $col ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>
</body>
</html>
