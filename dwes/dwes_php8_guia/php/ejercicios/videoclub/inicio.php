<?php
declare(strict_types=1);

/**
 * Script de prueba del Proyecto Videoclub (actividades 334–337).
 * Ejecutar desde navegador o con: php inicio.php
 */
require_once __DIR__ . '/autoload.php';

use Dwes\ProyectoVideoclub\Videoclub;

$vc = new Videoclub('Severo 8A');

// Encadenamiento de métodos al cargar catálogo y socios
$vc->incluirCintaVideo('Los cazafantasmas', 3.5, 107)
   ->incluirDvd('Origen', 15.0, 'es,en,fr', '16:9')
   ->incluirJuego('The Last of Us Part II', 49.99, 'PS4', 1, 1)
   ->incluirSocio('Amancio Ortega')
   ->incluirSocio('Pablo Picasso', 2);

// Alquiler múltiple atómico (336) y devolución (337)
$vc->alquilarSocioProductos(1, [1, 2, 3]);
echo "<p>En alquiler ahora: {$vc->getNumProductosAlquilados()} | Total histórico: {$vc->getNumTotalAlquileres()}</p>";

// Intento sobre soporte ya alquilado -> no alquila nada
$vc->alquilarSocioProductos(2, [1, 2]);

// Devolución encadenada
$vc->devolverSocioProducto(1, 2)->devolverSocioProductos(1, [1, 3]);
echo "<p>Tras devolver todo -> En alquiler: {$vc->getNumProductosAlquilados()} | Histórico: {$vc->getNumTotalAlquileres()}</p>";
