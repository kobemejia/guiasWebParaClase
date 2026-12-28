<?php
declare(strict_types=1);

namespace Dwes\ProyectoVideoclub;

class Juego extends Soporte
{
    public function __construct(
        string $titulo,
        int $numero,
        float $precio,
        public string $consola,
        private int $minNumJugadores,
        private int $maxNumJugadores,
    ) {
        parent::__construct($titulo, $numero, $precio);
    }

    public function muestraJugadoresPosibles(): string
    {
        if ($this->minNumJugadores === 1 && $this->maxNumJugadores === 1) {
            return 'Para un jugador';
        }
        if ($this->minNumJugadores === $this->maxNumJugadores) {
            return "Para {$this->minNumJugadores} jugadores";
        }
        return "De {$this->minNumJugadores} a {$this->maxNumJugadores} jugadores";
    }

    public function muestraResumen(): void
    {
        echo "<br><strong>Juego para: {$this->consola}</strong>";
        parent::muestraResumen();
        echo '<br>' . $this->muestraJugadoresPosibles() . '<br>';
    }
}
