<?php
declare(strict_types=1);

/**
 * Ejercicio 305 — 305EmpleadoSueldo.php
 * Convierte SUELDO_TOPE en una propiedad estática compartida por todas las
 * instancias ($sueldoTope) con sus métodos estáticos getter y setter.
 */
class Empleado
{
    private static float $sueldoTope = 3333.0;

    /** @var int[] */
    private array $telefonos = [];

    public function __construct(
        private string $nombre,
        private string $apellidos,
        private float $sueldo = 1000.0,
    ) {}

    public static function getSueldoTope(): float { return self::$sueldoTope; }
    public static function setSueldoTope(float $nuevoTope): void { self::$sueldoTope = $nuevoTope; }

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }
    public function debePagarImpuestos(): bool { return $this->sueldo > self::$sueldoTope; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }
}
