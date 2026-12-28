<?php
declare(strict_types=1);

/**
 * Ejercicio 309 — 309PersonaE.php
 * Añade la propiedad $edad en Persona. Solo paga impuestos si tiene más de 21 años
 * Y además supera el sueldo tope.
 */
class Persona
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
        protected int $edad,
    ) {}

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getEdad(): int { return $this->edad; }
    public function setEdad(int $edad): void { $this->edad = $edad; }
    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }

    public static function toHtml(Persona $p): string
    {
        return '<p>' . htmlspecialchars($p->getNombreCompleto()) . " ({$p->getEdad()} años)</p>";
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

    public function getSueldo(): float { return $this->sueldo; }
    public function getTelefonos(): array { return $this->telefonos; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }

    public function debePagarImpuestos(): bool
    {
        return $this->edad > 21 && $this->sueldo > self::$sueldoTope;
    }

    public static function toHtml(Persona $p): string
    {
        $html = parent::toHtml($p);
        if ($p instanceof Empleado) {
            $html .= "<p>Sueldo: {$p->getSueldo()} € | Paga impuestos: "
                   . ($p->debePagarImpuestos() ? 'Sí' : 'No') . '</p>';
        }
        return $html;
    }
}
