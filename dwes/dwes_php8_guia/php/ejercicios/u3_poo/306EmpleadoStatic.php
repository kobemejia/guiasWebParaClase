<?php
declare(strict_types=1);

/**
 * Ejercicio 306 — 306EmpleadoStatic.php
 * Añade getTelefonos() y el método estático toHtml(Empleado $emp): string
 * que devuelve un párrafo con los datos y una lista ordenada <ol> de teléfonos.
 */
class Empleado
{
    private static float $sueldoTope = 3333.0;
    /** @var int[] */
    private array $telefonos = [];

    public function __construct(
        private string $nombre,
        private string $apellidos,
        private float $sueldo = 1000.0,
    ) {}

    public static function getSueldoTope(): float { return self::$sueldoTope; }
    public static function setSueldoTope(float $nuevoTope): void { self::$sueldoTope = $nuevoTope; }

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getSueldo(): float { return $this->sueldo; }
    public function setSueldo(float $sueldo): void { $this->sueldo = $sueldo; }
    /** @return int[] */
    public function getTelefonos(): array { return $this->telefonos; }

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }
    public function debePagarImpuestos(): bool { return $this->sueldo > self::$sueldoTope; }
    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    public function listarTelefonos(): string { return implode(', ', $this->telefonos); }
    public function vaciarTelefonos(): void { $this->telefonos = []; }

    public static function toHtml(Empleado $emp): string
    {
        $impuestos = $emp->debePagarImpuestos() ? 'Sí' : 'No';
        $html  = "<p><strong>" . htmlspecialchars($emp->getNombreCompleto()) . "</strong> — ";
        $html .= number_format($emp->getSueldo(), 2, ',', '.') . " € (Impuestos: {$impuestos})</p>";

        $telefonos = $emp->getTelefonos();
        if (!empty($telefonos)) {
            $html .= '<ol>';
            foreach ($telefonos as $tel) {
                $html .= "<li>{$tel}</li>";
            }
            $html .= '</ol>';
        }
        return $html;
    }
}
