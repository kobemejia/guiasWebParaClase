<?php
declare(strict_types=1);

namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;

/**
 * Actividad 334: alquilar() y devolver() lanzan excepciones específicas
 * (sin capturarlas) y devuelven $this para permitir encadenamiento de métodos.
 */
class Cliente
{
    /** @var Soporte[] */
    private array $soportesAlquilados = [];
    private int $numSoportesAlquilados = 0;

    public function __construct(
        public string $nombre,
        private int $numero,
        private int $maxAlquilerConcurrente = 3,
    ) {}

    public function getNumero(): int { return $this->numero; }
    public function getNumSoportesAlquilados(): int { return $this->numSoportesAlquilados; }

    public function tieneAlquilado(Soporte $s): bool
    {
        return in_array($s, $this->soportesAlquilados, true);
    }

    public function alquilar(Soporte $s): self
    {
        if ($this->tieneAlquilado($s)) {
            throw new SoporteYaAlquiladoException("El cliente ya tiene alquilado '{$s->titulo}'.");
        }
        if ($this->numSoportesAlquilados >= $this->maxAlquilerConcurrente) {
            throw new CupoSuperadoException(
                "Este cliente tiene {$this->maxAlquilerConcurrente} elementos alquilados. No puede alquilar más hasta devolver algo."
            );
        }

        $s->alquilado = true;
        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;
        return $this; // Encadenamiento fluido
    }

    public function devolver(int $numSoporte): self
    {
        foreach ($this->soportesAlquilados as $idx => $s) {
            if ($s->getNumero() === $numSoporte) {
                $s->alquilado = false;
                unset($this->soportesAlquilados[$idx]);
                $this->soportesAlquilados = array_values($this->soportesAlquilados);
                $this->numSoportesAlquilados--;
                return $this;
            }
        }
        throw new SoporteNoEncontradoException('No se ha podido encontrar el soporte en los alquileres de este cliente.');
    }

    public function listarAlquileres(): void
    {
        echo "<p><strong>El cliente tiene {$this->numSoportesAlquilados} soportes alquilados</strong></p>";
        foreach ($this->soportesAlquilados as $s) {
            $s->muestraResumen();
        }
    }
}
