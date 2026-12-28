<?php
declare(strict_types=1);

/**
 * Ejercicio 303 (PHP 8) — 303EmpleadoConstructor8.php
 * Misma clase utilizando PROMOCIÓN DE PROPIEDADES DEL CONSTRUCTOR (PHP 8):
 * la visibilidad, el tipo y el valor por defecto se declaran una sola vez.
 */
class Empleado
{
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
    public function debePagarImpuestos(): bool { return $this->sueldo > 3333; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }
}
