<?php
declare(strict_types=1);

/**
 * Ejercicio 303 (PHP 7) — 303EmpleadoConstructor.php
 * Elimina los setters de nombre y apellidos y los inicializa por constructor.
 * El sueldo es opcional y toma 1000 € por defecto.
 */
class Empleado
{
    private string $nombre;
    private string $apellidos;
    private float $sueldo;
    /** @var int[] */
    private array $telefonos = [];

    // Constructor clásico PHP 7: declaramos propiedades y asignamos manualmente
    public function __construct(string $nombre, string $apellidos, float $sueldo = 1000.0)
    {
        $this->nombre    = $nombre;
        $this->apellidos = $apellidos;
        $this->sueldo    = $sueldo;
    }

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
