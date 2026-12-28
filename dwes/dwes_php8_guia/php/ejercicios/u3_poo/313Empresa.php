<?php
declare(strict_types=1);

/**
 * Ejercicio 313 — 313Empresa.php
 * Clase Empresa que agrupa objetos Trabajador (Empleado y Gerente)
 * y calcula el coste total en nóminas usando polimorfismo.
 */
require_once __DIR__ . '/312Trabajador.php';

class Empresa
{
    /** @var Trabajador[] */
    private array $trabajadores = [];

    public function __construct(
        private string $nombre,
        private string $direccion,
    ) {}

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }

    public function getDireccion(): string { return $this->direccion; }
    public function setDireccion(string $direccion): void { $this->direccion = $direccion; }

    public function anyadirTrabajador(Trabajador $t): void
    {
        $this->trabajadores[] = $t;
    }

    public function listarTrabajadoresHtml(): string
    {
        $html = '<h3>' . htmlspecialchars($this->nombre) . ' — ' . htmlspecialchars($this->direccion) . '</h3>';
        foreach ($this->trabajadores as $trabajador) {
            $html .= Trabajador::toHtml($trabajador);
        }
        return $html;
    }

    public function getCosteNominas(): float
    {
        $total = 0.0;
        foreach ($this->trabajadores as $t) {
            // Despacho polimórfico: ejecuta la versión de Empleado o Gerente
            $total += $t->calcularSueldo();
        }
        return $total;
    }
}
