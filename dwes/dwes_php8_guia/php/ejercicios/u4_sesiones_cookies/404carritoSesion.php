<?php
declare(strict_types=1);

/**
 * Práctica 404 — 404carritoSesion.php (Carrito de compras en $_SESSION)
 * Guarda cantidades por ID de producto en la sesión del servidor para que
 * el usuario NO pueda manipular precios desde el navegador (cookie).
 */

session_start();

// Catálogo maestro en servidor (el precio nunca viene del cliente)
$catalogo = [
    1 => ['nombre' => 'Manual PHP 8',      'precio' => 24.90],
    2 => ['nombre' => 'Curso PDO & SQL',   'precio' => 19.50],
    3 => ['nombre' => 'Taza Developer',    'precio' => 12.00],
];

// Inicializamos el array del carrito si no existe todavía
$_SESSION['carrito'] ??= [];

if (isset($_GET['add'])) {
    $id = (int) $_GET['add'];
    if (isset($catalogo[$id])) {
        $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;
    }
    header('Location: 404carritoSesion.php');
    exit;
}

if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header('Location: 404carritoSesion.php');
    exit;
}

echo '<h2>Catálogo</h2><ul>';
foreach ($catalogo as $id => $prod) {
    echo "<li>{$prod['nombre']} — " . number_format($prod['precio'], 2, ',', '.') . " € ";
    echo "<a href='?add={$id}'>[Añadir]</a></li>";
}
echo '</ul><h2>Tu carrito (en $_SESSION)</h2>';

if (empty($_SESSION['carrito'])) {
    echo '<p>El carrito está vacío.</p>';
} else {
    $total = 0.0;
    echo '<ul>';
    foreach ($_SESSION['carrito'] as $id => $qty) {
        $subtotal = $catalogo[$id]['precio'] * $qty;
        $total += $subtotal;
        echo "<li>{$catalogo[$id]['nombre']} × {$qty} = " . number_format($subtotal, 2, ',', '.') . ' €</li>';
    }
    echo '</ul><p><strong>Total: ' . number_format($total, 2, ',', '.') . ' €</strong></p>';
    echo '<p><a href="?vaciar=1">Vaciar carrito</a></p>';
}
