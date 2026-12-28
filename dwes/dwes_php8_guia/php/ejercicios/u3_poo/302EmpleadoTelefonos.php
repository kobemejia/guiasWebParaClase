<?php
declare(strict_types=1);

/**
 * Ejercicio 302 — 302EmpleadoTelefonos.php
 * Amplía Empleado añadiendo un array privado de teléfonos y tres métodos:
 * anyadirTelefono(), listarTelefonos() y vaciarTelefonos().
 */
class Empleado
{
    private string $nombre = '';
    private string $apellidos = '';
    private float $sueldo = 0.0;
    /** @var int[] */
    private array $telefonos = [];

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }

    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $apellidos): void { $this->apellidos = $apellidos; }

    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }

    public function getNombreCompleto(): string
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    public function debePagarImpuestos(): bool
    {
        return $this->sueldo > 3333;
    }

    // Gestión del array de teléfonos
    public function anyadirTelefono(int $telefono): void
    {
        $this->telefonos[] = $telefono;
    }

    public function listarTelefonos(): string
    {
        return implode(', ', $this->telefonos);
    }

    public function vaciarTelefonos(): void
    {
        $this->telefonos = [];
    }
}
