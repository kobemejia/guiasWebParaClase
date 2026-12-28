<?php
declare(strict_types=1);

/**
 * Ejercicio 301 — 301Empleado.php
 * Clase Empleado con nombre, apellidos y sueldo encapsulados con getters/setters.
 * Métodos: getNombreCompleto(): string y debePagarImpuestos(): bool (> 3333 €).
 */
class Empleado
{
    private string $nombre = '';
    private string $apellidos = '';
    private float $sueldo = 0.0;

    // Getters y setters
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }

    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $apellidos): void { $this->apellidos = $apellidos; }

    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }

    // Resto de métodos
    public function getNombreCompleto(): string
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    public function debePagarImpuestos(): bool
    {
        return $this->sueldo > 3333;
    }
}

// Prueba rápida si se ejecuta directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $emp = new Empleado();
    $emp->setNombre('Laura');
    $emp->setApellidos('Martín');
    $emp->setSueldo(3500);
    echo $emp->getNombreCompleto() . ' -> Impuestos: ' . ($emp->debePagarImpuestos() ? 'Sí' : 'No') . PHP_EOL;
}
