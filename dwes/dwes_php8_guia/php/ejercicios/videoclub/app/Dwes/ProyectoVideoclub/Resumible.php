<?php
declare(strict_types=1);

namespace Dwes\ProyectoVideoclub;

/**
 * Interfaz que obliga a cualquier soporte a mostrar su resumen por pantalla.
 */
interface Resumible
{
    public function muestraResumen(): void;
}
