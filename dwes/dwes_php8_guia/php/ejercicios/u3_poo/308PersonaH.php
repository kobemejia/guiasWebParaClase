<?php
declare(strict_types=1);

/**
 * Ejercicio 308 — 308PersonaH.php
 * Polimorfismo en métodos estáticos: Persona define toHtml(Persona $p) y
 * Empleado lo sobrescribe respetando la firma y comprobando instanceof.
 */
class Persona
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
    ) {}

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }

    public static function toHtml(Persona $p): string
    {
        return '<p>Persona: ' . htmlspecialchars($p->getNombreCompleto()) . '</p>';
    }
}

class Empleado extends Persona
{
    private static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public function __construct(string $nombre, string $apellidos, private float $sueldo = 1000.0)
    {
        parent::__construct($nombre, $apellidos);
    }

    public function getSueldo(): float { return $this->sueldo; }
    public function getTelefonos(): array { return $this->telefonos; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function debePagarImpuestos(): bool { return $this->sueldo > self::$sueldoTope; }

    public static function toHtml(Persona $p): string
    {
        $html = parent::toHtml($p);
        // Verificamos el tipo concreto antes de llamar a métodos propios de Empleado
        if ($p instanceof Empleado) {
            $html .= "<p>Sueldo: {$p->getSueldo()} € | Impuestos: "
                   . ($p->debePagarImpuestos() ? 'Sí' : 'No') . '</p>';
            if ($p->getTelefonos()) {
                $html .= '<ol><li>' . implode('</li><li>', $p->getTelefonos()) . '</li></ol>';
            }
        }
        return $html;
    }
}
