<?php
declare(strict_types=1);

namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\ClienteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;

/**
 * Actividades 334–337: gestión de productos, socios, contadores de alquileres,
 * alquiler múltiple todo-o-nada y devolución individual/múltiple encadenable.
 */
class Videoclub
{
    /** @var Soporte[] */
    private array $productos = [];
    private int $numProductos = 0;

    /** @var Cliente[] */
    private array $socios = [];
    private int $numSocios = 0;

    private int $numProductosAlquilados = 0;
    private int $numTotalAlquileres = 0;

    public function __construct(private string $nombre) {}

    public function getNumProductosAlquilados(): int { return $this->numProductosAlquilados; }
    public function getNumTotalAlquileres(): int { return $this->numTotalAlquileres; }

    private function incluirProducto(Soporte $p): void
    {
        $this->productos[$p->getNumero()] = $p;
        $this->numProductos++;
    }

    public function incluirCintaVideo(string $titulo, float $precio, int $duracion): self
    {
        $this->incluirProducto(new CintaVideo($titulo, $this->numProductos + 1, $precio, $duracion));
        return $this;
    }

    public function incluirDvd(string $titulo, float $precio, string $idiomas, string $pantalla): self
    {
        $this->incluirProducto(new Dvd($titulo, $this->numProductos + 1, $precio, $idiomas, $pantalla));
        return $this;
    }

    public function incluirJuego(string $titulo, float $precio, string $consola, int $minJ, int $maxJ): self
    {
        $this->incluirProducto(new Juego($titulo, $this->numProductos + 1, $precio, $consola, $minJ, $maxJ));
        return $this;
    }

    public function incluirSocio(string $nombre, int $maxAlquileres = 3): self
    {
        $num = $this->numSocios + 1;
        $this->socios[$num] = new Cliente($nombre, $num, $maxAlquileres);
        $this->numSocios++;
        return $this;
    }

    public function alquilarSocioProducto(int $numCliente, int $numSoporte): self
    {
        try {
            $socio = $this->socios[$numCliente] ?? throw new ClienteNoEncontradoException("Socio #{$numCliente} no encontrado.");
            $soporte = $this->productos[$numSoporte] ?? throw new SoporteNoEncontradoException("Soporte #{$numSoporte} no encontrado.");
            if ($soporte->alquilado) {
                throw new SoporteYaAlquiladoException("El soporte '{$soporte->titulo}' ya está alquilado.");
            }
            $socio->alquilar($soporte);
            $this->numProductosAlquilados++;
            $this->numTotalAlquileres++;
        } catch (ClienteNoEncontradoException | SoporteNoEncontradoException | SoporteYaAlquiladoException | CupoSuperadoException $e) {
            echo "<p style='color:#e11d48'><strong>Error:</strong> {$e->getMessage()}</p>";
        }
        return $this;
    }

    /**
     * Actividad 336: Alquiler atómico (todo o nada).
     * Comprueba primero que TODOS los soportes existan y estén libres.
     */
    public function alquilarSocioProductos(int $numSocio, array $numerosProductos): self
    {
        try {
            $socio = $this->socios[$numSocio] ?? throw new ClienteNoEncontradoException("Socio #{$numSocio} no encontrado.");
            $aAlquilar = [];

            // Fase 1: validación completa sin modificar estado
            foreach ($numerosProductos as $num) {
                $soporte = $this->productos[$num] ?? throw new SoporteNoEncontradoException("Soporte #{$num} no encontrado.");
                if ($soporte->alquilado) {
                    throw new SoporteYaAlquiladoException("'{$soporte->titulo}' no está disponible; se cancela todo el lote.");
                }
                $aAlquilar[] = $soporte;
            }

            // Fase 2: alquiler efectivo
            foreach ($aAlquilar as $soporte) {
                $socio->alquilar($soporte);
                $this->numProductosAlquilados++;
                $this->numTotalAlquileres++;
            }
        } catch (ClienteNoEncontradoException | SoporteNoEncontradoException | SoporteYaAlquiladoException | CupoSuperadoException $e) {
            echo "<p style='color:#e11d48'><strong>Error en lote:</strong> {$e->getMessage()}</p>";
        }
        return $this;
    }

    /** Actividad 337: devolución individual encadenable. */
    public function devolverSocioProducto(int $numSocio, int $numeroProducto): self
    {
        try {
            $socio = $this->socios[$numSocio] ?? throw new ClienteNoEncontradoException("Socio #{$numSocio} no encontrado.");
            $socio->devolver($numeroProducto);
            $this->numProductosAlquilados = max(0, $this->numProductosAlquilados - 1);
        } catch (ClienteNoEncontradoException | SoporteNoEncontradoException $e) {
            echo "<p style='color:#e11d48'><strong>Error al devolver:</strong> {$e->getMessage()}</p>";
        }
        return $this;
    }

    /** Actividad 337: devolución múltiple encadenable. */
    public function devolverSocioProductos(int $numSocio, array $numerosProductos): self
    {
        foreach ($numerosProductos as $num) {
            $this->devolverSocioProducto($numSocio, (int) $num);
        }
        return $this;
    }

    public function listarSocios(): void
    {
        echo "<h3>Socios de {$this->nombre}</h3>";
        foreach ($this->socios as $s) {
            echo "<p>Socio #{$s->getNumero()}: <strong>{$s->nombre}</strong> ({$s->getNumSoportesAlquilados()} alquilados)</p>";
        }
    }
}
