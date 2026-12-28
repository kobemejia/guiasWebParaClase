<?php
declare(strict_types=1);

/**
 * Ejercicio 307 — 307Persona.php
 * Clase padre Persona con nombre y apellidos protegidos (accesibles en subclases).
 */
class Persona
{
    public function __construct(
        protected string $nombre,
        protected string $apellidos,
    ) {}

    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }

    public function getNombreCompleto(): string
    {
        return "{$this->nombre} {$this->apellidos}";
    }
}
