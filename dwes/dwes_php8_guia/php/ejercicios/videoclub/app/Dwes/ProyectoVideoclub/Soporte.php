<?php
declare(strict_types=1);

namespace Dwes\ProyectoVideoclub;

/**
 * Clase abstracta base para todos los productos del videoclub.
 * Incluye la propiedad pública $alquilado (actividad 335).
 */
abstract class Soporte implements Resumible
{
    private const IVA = 0.21;
    public bool $alquilado = false;

    public function __construct(
        public string $titulo,
        protected int $numero,
        private float $precio,
    ) {}

    public function getPrecio(): float { return $this->precio; }
    public function getPrecioConIva(): float { return $this->precio * (1 + self::IVA); }
    public function getNumero(): int { return $this->numero; }

    public function muestraResumen(): void
    {
        echo "<br><em>{$this->titulo}</em>";
        echo "<br>{$this->precio} € (IVA no incluido)";
    }
}
