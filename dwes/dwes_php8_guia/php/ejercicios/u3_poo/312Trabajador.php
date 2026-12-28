<?php
declare(strict_types=1);

/**
 * Ejercicio 312 — 312Trabajador.php
 * Jerarquía completa: Persona (abstract) -> Trabajador (abstract) -> Empleado / Gerente.
 * Trabajador almacena los teléfonos y define el contrato abstracto calcularSueldo().
 */
abstract class Persona
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
        protected int $edad,
    ) {}

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }
    public function getEdad(): int { return $this->edad; }

    abstract public static function toHtml(Persona $p): string;
}

abstract class Trabajador extends Persona
{
    protected static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public static function setSueldoTope(float $tope): void { self::$sueldoTope = $tope; }
    public static function getSueldoTope(): float { return self::$sueldoTope; }

    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function getTelefonos(): array { return $this->telefonos; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }

    abstract public function calcularSueldo(): float;

    public function debePagarImpuestos(): bool
    {
        return $this->edad > 21 && $this->calcularSueldo() > self::$sueldoTope;
    }

    public static function toHtml(Persona $p): string
    {
        if (!$p instanceof Trabajador) {
            return '<p>' . htmlspecialchars($p->getNombreCompleto()) . '</p>';
        }
        $sueldo = number_format($p->calcularSueldo(), 2, ',', '.');
        $imp    = $p->debePagarImpuestos() ? 'Sí' : 'No';
        $rol    = $p instanceof Gerente ? 'Gerente' : 'Empleado';
        $html   = "<p><strong>[{$rol}]</strong> " . htmlspecialchars($p->getNombreCompleto())
                . " ({$p->getEdad()} años) — Sueldo: {$sueldo} € (Impuestos: {$imp})</p>";
        if ($p->getTelefonos()) {
            $html .= '<ol><li>' . implode('</li><li>', $p->getTelefonos()) . '</li></ol>';
        }
        return $html;
    }
}

class Empleado extends Trabajador
{
    public function __construct(
        string $nombre,
        string $apellidos,
        int $edad,
        private float $horasTrabajadas,
        private float $precioPorHora,
    ) {
        parent::__construct($nombre, $apellidos, $edad);
    }

    public function calcularSueldo(): float
    {
        return $this->horasTrabajadas * $this->precioPorHora;
    }
}

class Gerente extends Trabajador
{
    public function __construct(
        string $nombre,
        string $apellidos,
        int $edad,
        private float $salario,
    ) {
        parent::__construct($nombre, $apellidos, $edad);
    }

    public function calcularSueldo(): float
    {
        // Incremento porcentual basado en la edad
        return $this->salario + ($this->salario * $this->edad / 100);
    }
}
