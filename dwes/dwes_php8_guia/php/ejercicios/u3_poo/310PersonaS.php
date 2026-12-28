<?php
declare(strict_types=1);

/**
 * Ejercicio 310 — 310PersonaS.php
 * Implementa el método mágico __toString(): string para poder hacer echo $persona
 * directamente sin llamar a métodos estáticos.
 */
class Persona
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
        protected int $edad,
    ) {}

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }
    public function getEdad(): int { return $this->edad; }

    public function __toString(): string
    {
        return "<p>{$this->getNombreCompleto()} ({$this->edad} años)</p>";
    }
}

class Empleado extends Persona
{
    private static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public function __construct(string $nombre, string $apellidos, int $edad, private float $sueldo = 1000.0)
    {
        parent::__construct($nombre, $apellidos, $edad);
    }

    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function debePagarImpuestos(): bool { return $this->edad > 21 && $this->sueldo > self::$sueldoTope; }

    public function __toString(): string
    {
        $base = parent::__toString();
        $imp  = $this->debePagarImpuestos() ? 'Sí' : 'No';
        $tels = $this->telefonos ? '<ol><li>' . implode('</li><li>', $this->telefonos) . '</li></ol>' : '';
        return "{$base}<p>Sueldo: {$this->sueldo} € (Impuestos: {$imp})</p>{$tels}";
    }
}
