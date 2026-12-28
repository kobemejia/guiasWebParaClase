<?php
declare(strict_types=1);

/**
 * Práctica 402 — 402preferenciasTema.php (Cookies + validación de lista blanca)
 * Permite al usuario elegir un color de fondo preferido y recordarlo 7 días.
 */

$coloresPermitidos = [
    'oscuro' => '#0f172a',
    'azul'   => '#172554',
    'verde'  => '#064e3b',
    'claro'  => '#f8fafc',
];

if (isset($_POST['tema']) && array_key_exists($_POST['tema'], $coloresPermitidos)) {
    setcookie('tema_preferido', $_POST['tema'], [
        'expires'  => time() + 60 * 60 * 24 * 7, // 7 días
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: 402preferenciasTema.php');
    exit;
}

$claveTema = $_COOKIE['tema_preferido'] ?? 'oscuro';
if (!array_key_exists($claveTema, $coloresPermitidos)) {
    $claveTema = 'oscuro';
}
$bg = $coloresPermitidos[$claveTema];
$fg = $claveTema === 'claro' ? '#0f172a' : '#f8fafc';
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>402 · Preferencias en Cookie</title></head>
<body style="background:<?= $bg ?>;color:<?= $fg ?>;font-family:sans-serif;padding:2rem;">
  <h1>Tema guardado en cookie: <?= htmlspecialchars($claveTema) ?></h1>
  <form method="post">
    <select name="tema">
      <?php foreach ($coloresPermitidos as $nombre => $hex): ?>
        <option value="<?= $nombre ?>" <?= $nombre === $claveTema ? 'selected' : '' ?>>
          <?= ucfirst($nombre) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Guardar preferencia</button>
  </form>
</body>
</html>
