<?php
declare(strict_types=1);

/**
 * Estructura central del temario para alimentar la barra lateral y el mapa mental.
 */
$ramasMapaMental = [
    [
        'titulo' => 'U1 · Arquitecturas Web',
        'color'  => '#38bdf8',
        'hojas'  => [
            ['texto' => 'Tradicional vs SPA', 'href' => '#u1-spa'],
            ['texto' => '3 Capas: Tier vs Layer', 'href' => '#u1-capas'],
            ['texto' => 'Patrón MVC', 'href' => '#u1-mvc'],
        ],
    ],
    [
        'titulo' => 'U2 · Fundamentos PHP 8',
        'color'  => '#a78bfa',
        'hojas'  => [
            ['texto' => 'Salida, comentarios y constantes', 'href' => '#u2-sintaxis'],
            ['texto' => 'Operadores, flujo y flags', 'href' => '#u2-flujo'],
            ['texto' => 'Arrays asociativos y 2D', 'href' => '#u2-arrays'],
            ['texto' => 'Funciones (...), ámbito e include', 'href' => '#u2-funciones'],
            ['texto' => 'printf, sprintf y matemáticas', 'href' => '#u2-math'],
        ],
    ],
    [
        'titulo' => 'U3 · POO en PHP 8',
        'color'  => '#34d399',
        'hojas'  => [
            ['texto' => 'Clases, orden y promoción PHP 8', 'href' => '#u3-clases'],
            ['texto' => 'Estáticas, herencia y abstractas', 'href' => '#u3-herencia'],
            ['texto' => 'Métodos mágicos', 'href' => '#u3-magicos'],
            ['texto' => 'Namespaces y autoload', 'href' => '#u3-namespaces'],
            ['texto' => 'Errores, excepciones y SPL', 'href' => '#u3-excepciones'],
        ],
    ],
    [
        'titulo' => 'U4 · Sesiones y Cookies',
        'color'  => '#fbbf24',
        'hojas'  => [
            ['texto' => 'HTTP sin estado y comparativa', 'href' => '#u4-http'],
            ['texto' => 'Cookies: setcookie() y $_COOKIE', 'href' => '#u4-cookies'],
            ['texto' => 'Sesiones: session_start() y $_SESSION', 'href' => '#u4-sesiones'],
            ['texto' => 'Simulador interactivo HTTP', 'href' => '#u4-simulador'],
        ],
    ],
    [
        'titulo' => 'Práctica · Ejercicios Resueltos',
        'color'  => '#fb7185',
        'hojas'  => [
            ['texto' => 'U2: 206, 207, 226–228, 237–238', 'href' => '#practica'],
            ['texto' => 'U3: Empleado → EmpresaI (301–314)', 'href' => '#practica'],
            ['texto' => 'Proyecto Videoclub (334–337)', 'href' => '#practica'],
            ['texto' => 'U4: Cookies y Sesiones (401–404)', 'href' => '#practica'],
        ],
    ],
];
