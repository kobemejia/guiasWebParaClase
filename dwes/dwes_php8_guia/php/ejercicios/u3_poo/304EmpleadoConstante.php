<?php
declare(strict_types=1);

/**
 * Ejercicio 304 — 304EmpleadoConstante.php
 * Sustituye el literal 3333 por la constante de clase SUELDO_TOPE.
 * Se accede dentro de la clase con self::SUELDO_TOPE.
 */
class Empleado
{
    public const SUELDO_TOPE = 3333.0;

    /** @var int[] */
    private array $telefonos = [];

    public function __construct(
        private string $nombre,
        private string $apellidos,
        private float $sueldo = 1000.0,
    ) {}

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }

    public function debePagarImpuestos(): bool
    {
        return $this->sueldo > self::SUELDO_TOPE;
    }

    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }
}
