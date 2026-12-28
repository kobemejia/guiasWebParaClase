<?php
declare(strict_types=1);

/**
 * Ejemplo comentado: Gestión clásica de errores vs Excepciones try/catch/finally.
 * En PHP moderno, cualquier fallo de dominio (división por cero, saldo insuficiente)
 * debe lanzarse con "throw" y capturarse con bloques catch específicos primero.
 */

class DivisionPorCeroException extends InvalidArgumentException {}

function dividir(float $dividendo, float $divisor): float
{
    if ($divisor == 0.0) {
        // Lanzamos una excepción personalizada con mensaje y código de error
        throw new DivisionPorCeroException('No se puede dividir entre cero.', 1001);
    }
    return $dividendo / $divisor;
}

try {
    echo dividir(10, 2) . PHP_EOL; // 5
    echo dividir(10, 0) . PHP_EOL; // Lanza DivisionPorCeroException
} catch (DivisionPorCeroException $e) {
    echo "[Error #{$e->getCode()}] {$e->getMessage()}" . PHP_EOL;
} catch (Throwable $e) {
    // Throwable captura tanto Exception como Error del motor PHP
    echo 'Error inesperado: ' . $e->getMessage() . PHP_EOL;
} finally {
    // Se ejecuta SIEMPRE (ideal para cerrar ficheros o liberar recursos)
    echo 'Operación finalizada.' . PHP_EOL;
}
