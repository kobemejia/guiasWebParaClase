<?php
declare(strict_types=1);

/**
 * Ejercicio 311 — 311PersonaA.php
 * Persona pasa a ser una clase ABSTRACTA (no instanciable) cuyo método estático
 * toHtml(Persona $p) debe ser implementado obligatoriamente por sus subclases.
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

class Empleado extends Persona
{
    private static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public function __construct(string $nombre, string $apellidos, int $edad, private float $sueldo = 1000.0)
    {
        parent::__construct($nombre, $apellidos, $edad);
    }

    public function getSueldo(): float { return $this->sueldo; }
    public function getTelefonos(): array { return $this->telefonos; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function debePagarImpuestos(): bool { return $this->edad > 21 && $this->sueldo > self::$sueldoTope; }

    public static function toHtml(Persona $p): string
    {
        if (!$p instanceof Empleado) {
            return '<p>' . htmlspecialchars($p->getNombreCompleto()) . '</p>';
        }
        return '<p>' . htmlspecialchars($p->getNombreCompleto()) . " ({$p->getEdad()} años) — {$p->getSueldo()} €</p>";
    }
}
