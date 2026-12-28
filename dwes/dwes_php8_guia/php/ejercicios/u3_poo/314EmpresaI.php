<?php
declare(strict_types=1);

/**
 * Ejercicio 314 — 314EmpresaI.php
 * Define la interfaz JSerializable con toJSON() y toSerialize().
 * Las clases concretas (Empleado, Gerente, Empresa) la implementan.
 */
interface JSerializable
{
    public function toJSON(): string;
    public function toSerialize(): string;
}

abstract class PersonaI
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
        protected int $edad,
    ) {}

    public function getNombreCompleto(): string { return "{$this->nombre} {$this->apellidos}"; }
    abstract public static function toHtml(PersonaI $p): string;
}

abstract class TrabajadorI extends PersonaI
{
    /** @var int[] */
    protected array $telefonos = [];

    public function anyadirTelefono(int $telefono): void { $this->telefonos[] = $telefono; }
    abstract public function calcularSueldo(): float;

    public static function toHtml(PersonaI $p): string
    {
        return '<p>' . htmlspecialchars($p->getNombreCompleto()) . '</p>';
    }
}

class EmpleadoI extends TrabajadorI implements JSerializable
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

    public function calcularSueldo(): float { return $this->horasTrabajadas * $this->precioPorHora; }

    public function toJSON(): string
    {
        $mapa = new stdClass();
        foreach ($this as $clave => $valor) {
            $mapa->$clave = $valor;
        }
        return (string) json_encode($mapa, JSON_UNESCAPED_UNICODE);
    }

    public function toSerialize(): string { return serialize($this); }
}

class GerenteI extends TrabajadorI implements JSerializable
{
    public function __construct(
        string $nombre,
        string $apellidos,
        int $edad,
        private float $salario,
    ) {
        parent::__construct($nombre, $apellidos, $edad);
    }

    public function calcularSueldo(): float { return $this->salario + ($this->salario * $this->edad / 100); }

    public function toJSON(): string
    {
        $mapa = new stdClass();
        foreach ($this as $clave => $valor) {
            $mapa->$clave = $valor;
        }
        return (string) json_encode($mapa, JSON_UNESCAPED_UNICODE);
    }

    public function toSerialize(): string { return serialize($this); }
}

class EmpresaI implements JSerializable
{
    /** @var TrabajadorI[] */
    private array $trabajadores = [];

    public function __construct(private string $nombre, private string $direccion) {}

    public function anyadirTrabajador(TrabajadorI $t): void { $this->trabajadores[] = $t; }

    public function toJSON(): string
    {
        $datos = [
            'nombre'       => $this->nombre,
            'direccion'    => $this->direccion,
            'trabajadores' => array_map(
                fn(TrabajadorI $t) => $t instanceof JSerializable ? json_decode($t->toJSON(), true) : $t->getNombreCompleto(),
                $this->trabajadores
            ),
        ];
        return (string) json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function toSerialize(): string { return serialize($this); }
}
