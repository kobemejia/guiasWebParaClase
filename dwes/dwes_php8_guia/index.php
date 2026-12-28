<?php
declare(strict_types=1);

/**
 * Punto de entrada modular en PHP 8.
 * Levanta el servidor embebido desde la raíz del proyecto con:
 *   php -S localhost:8000
 */
require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/includes/helpers.php';
require_once __DIR__ . '/php/data/temario.php';
require_once __DIR__ . '/php/data/ejercicios.php';

require_once __DIR__ . '/php/layout/header.php';
require_once __DIR__ . '/php/secciones/mapa_mental.php';
require_once __DIR__ . '/php/secciones/u1_arquitecturas.php';
require_once __DIR__ . '/php/secciones/u2_fundamentos.php';
require_once __DIR__ . '/php/secciones/u3_poo.php';
require_once __DIR__ . '/php/secciones/u4_sesiones_cookies.php';
require_once __DIR__ . '/php/secciones/practica.php';
require_once __DIR__ . '/php/layout/footer.php';
