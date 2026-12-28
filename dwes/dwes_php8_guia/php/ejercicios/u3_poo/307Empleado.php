<?php
declare(strict_types=1);

/**
 * Ejercicio 307 — 307Empleado.php
 * Hereda de Persona; únicamente mantiene sueldo y teléfonos propios de un empleado.
 */
require_once __DIR__ . '/307Persona.php';

class Empleado extends Persona
{
    private static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public function __construct(
        string $nombre,
        string $apellidos,
        private float $sueldo = 1000.0,
    ) {
        // Delegamos la inicialización de los atributos heredados al padre
        parent::__construct($nombre, $apellidos);
    }

    public static function getSueldoTope(): float { return self::$sueldoTope; }
    public static function setSueldoTope(float $nuevoTope): void { self::$sueldoTope = $nuevoTope; }

    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }
    public function getTelefonos(): array { return $this->telefonos; }

    public function debePagarImpuestos(): bool { return $this->sueldo > self::$sueldoTope; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }

    public static function toHtml(Empleado $emp): string
    {
        $html = "<p>" . htmlspecialchars($emp->getNombreCompleto()) . " ({$emp->getSueldo()} €)</p>";
        if ($emp->getTelefonos()) {
            $html .= '<ol><li>' . implode('</li><li>', $emp->getTelefonos()) . '</li></ol>';
        }
        return $html;
    }
}
