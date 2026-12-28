<?php declare(strict_types=1); ?>
<div class="unit-banner">
  <div>
    <span class="unit-tag">Unidad 2</span>
    <h2>Fundamentos del Lenguaje PHP 8</h2>
    <p>Salida HTML, constantes, operadores, arrays asociativos y bidimensionales, funciones variádicas, ámbito, plantillas y matemáticas.</p>
  </div>
</div>

<article class="topic-card" id="u2-sintaxis">
  <div class="topic-head">
    <div>
      <span class="topic-badge purple">2.1 · Sintaxis básica</span>
      <h3>Salida de texto, comentarios y constantes</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u2-sintaxis"> Repasado</label>
  </div>
  <p>PHP puede incrustarse directamente dentro de HTML usando <code>&lt;?php ... ?&gt;</code>. La etiqueta corta <code>&lt;?= $expr ?&gt;</code> equivale exactamente a <code>&lt;?php echo $expr; ?&gt;</code> y es la forma recomendada dentro de plantillas HTML. A diferencia de <code>echo</code> (que admite múltiples argumentos y no devuelve valor), <code>print()</code> admite uno y devuelve siempre <code>1</code>.</p>
  <?= renderCode(<<<'PHP'
  <?php
  // Comentario de una sola línea
  /* Comentario de bloque
     que puede ocupar varias líneas */

  // Constantes: SIEMPRE en MAYÚSCULAS y SIN símbolo $
  define("PI", 3.1416); // Válida en tiempo de ejecución (también dentro de if)
  const IVA = 0.21;     // Definida en tiempo de compilación (admitida también en clases)

  echo "PI vale ", PI, " y el IVA es ", IVA;
  // Además existen constantes mágicas: __FILE__, __DIR__, __LINE__, __CLASS__
  ?>
  <p><?= "Atajo limpio para imprimir en HTML" ?></p>
  <p><?php print("Salida mediante print()"); ?></p>
  PHP, 'php', 'salida_constantes.php') ?>
</article>

<article class="topic-card" id="u2-flujo">
  <div class="topic-head">
    <div>
      <span class="topic-badge purple">2.2 · Operadores y control</span>
      <h3>Operadores aritméticos y salidas limpias de bucles (<em>flag</em> vs <code>break</code>)</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u2-flujo"> Repasado</label>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Operador</th><th>Nombre</th><th>Qué hace exactamente</th></tr></thead>
      <tbody>
        <tr><td><code>-$a</code></td><td>Negación</td><td>Invierte el signo de <code>$a</code>.</td></tr>
        <tr><td><code>+  -  *  /</code></td><td>Aritméticos básicos</td><td>Suma, resta, multiplicación y división (en PHP <code>/</code> devuelve <code>float</code> si no es exacta).</td></tr>
        <tr><td><code>$a % $b</code></td><td>Módulo (resto)</td><td>Resto entero de dividir <code>$a</code> entre <code>$b</code> (útil para paridad o descomposición de dinero).</td></tr>
        <tr><td><code>$a ** $b</code></td><td>Potencia</td><td>Eleva <code>$a</code> a la potencia <code>$b</code> (ej. <code>2 ** 3 === 8</code>).</td></tr>
      </tbody>
    </table>
  </div>
  <p>Aunque PHP dispone de <code>break</code> (corta el bucle) y <code>continue</code> (salta a la siguiente iteración), en código estructurado suele preferirse una <strong>variable bandera (<em>flag</em>)</strong> booleana en la condición del bucle para que exista un único punto de salida fácil de leer y depurar:</p>
  <?= renderCode(<<<'PHP'
  <?php
  // Variable flag: evita rupturas bruscas con break/continue
  $salir = false;

  for ($i = 1; $i <= 10 && !$salir; $i++) {
      if ($i === 5) {
          echo "Salgo limpiamente cuando i = 5";
          $salir = true; // En la siguiente comprobación del for el bucle termina
      }
  }
  PHP, 'php', 'bucle_con_flag.php') ?>
</article>

<article class="topic-card" id="u2-arrays">
  <div class="topic-head">
    <div>
      <span class="topic-badge purple">2.3 · Estructuras de datos</span>
      <h3>Arrays asociativos, bidimensionales y funciones esenciales</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u2-arrays"> Repasado</label>
  </div>
  <p>En PHP todos los arrays son mapas ordenados. Los <strong>arrays asociativos</strong> guardan pares <code>clave => valor</code> (por ejemplo, país → capital). <strong>Cuidado:</strong> si añades un elemento sin clave (<code>$capitales[] = "Madrid"</code>), PHP le asignará una clave numérica (<code>0</code>) mezclando índices con texto.</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Función</th><th>Qué devuelve / efecto</th><th>Cuándo usarla</th></tr></thead>
      <tbody>
        <tr><td><code>print_r($array)</code></td><td>Imprime estructura legible del array</td><td>Depuración rápida (en HTML conviene envolver en <code>&lt;pre&gt;</code>).</td></tr>
        <tr><td><code>var_dump($mixed)</code></td><td>Imprime tipo, longitud y valor exacto</td><td>Depuración precisa (distingue <code>null</code>, <code>false</code>, <code>""</code>, <code>0</code>).</td></tr>
        <tr><td><code>array_push($arr, $e)</code></td><td>Añade al final (modifica por referencia)</td><td>Insertar varios elementos seguidos (para uno basta <code>$arr[] = $e</code>).</td></tr>
        <tr><td><code>array_pop($arr)</code></td><td>Extrae y elimina el último elemento</td><td>Comportamiento de pila (LIFO).</td></tr>
        <tr><td><code>in_array($elem, $arr, true)</code></td><td><code>bool</code> si existe el valor</td><td>Usa el 3.º parámetro <code>true</code> para comparación estricta (<code>===</code>).</td></tr>
        <tr><td><code>array_keys($arr)</code></td><td>Nuevo array indexado con solo las claves</td><td>Obtener nombres de campos o países para ordenarlos.</td></tr>
        <tr><td><code>sort($arr)</code></td><td>Ordena por valor y <strong>reindexa</strong> claves a 0..N</td><td>Arrays secuenciales (para mantener claves asociativas usa <code>asort</code>).</td></tr>
        <tr><td><code>unset($arr['clave'])</code></td><td>Elimina la entrada indicada</td><td>Borrar una clave concreta sin alterar el resto.</td></tr>
      </tbody>
    </table>
  </div>
  <?= renderCode(<<<'PHP'
  <?php
  // Array asociativo (clave => valor)
  $capitales = [
      'Italia'   => 'Roma',
      'Francia'  => 'París',
      'Portugal' => 'Lisboa',
  ];
  $capitales['Alemania'] = 'Berlín';      // Añade nueva pareja clave-valor
  echo "Capital de Francia: {$capitales['Francia']}<br>";

  // Recorrido separando clave y valor
  foreach ($capitales as $pais => $ciudad) {
      echo "{$pais}: {$ciudad}<br>";
  }

  // OJO: asignar un array a otra variable realiza una COPIA (copy-on-write)
  $paises = array_keys($capitales);
  sort($paises);            // Ordena alfabéticamente: Alemania, Francia, Italia, Portugal
  unset($capitales['Francia']);

  // Array bidimensional (array de arrays asociativos = tabla)
  $menus = [
      ['Plato1' => 'Macarrones', 'Postre' => 'Helado de vainilla'],
      ['Plato1' => 'Sopa',       'Postre' => 'Arroz con leche'],
  ];
  echo "Postre del primer menú: " . $menus[0]['Postre'];
  PHP, 'php', 'arrays_asociativos_2d.php') ?>
</article>

<article class="topic-card" id="u2-funciones">
  <div class="topic-head">
    <div>
      <span class="topic-badge purple">2.4 · Modularidad</span>
      <h3>Operador <code>...</code> (variádico y <em>unpacking</em>), ámbito e <code>include</code></h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u2-funciones"> Repasado</label>
  </div>
  <p>El operador <code>...</code> tiene dos usos opuestos según dónde aparezca: en la <strong>definición</strong> de una función agrupa un número variable de argumentos en un array; en la <strong>llamada</strong> descompone un array en argumentos individuales.</p>
  <?= renderCode(<<<'PHP'
  <?php
  // 1) Uso variádico: recibe cualquier cantidad de números en $numeros (array)
  function sumaTodos(int ...$numeros): int|false
  {
      if (count($numeros) === 0) {
          return false; // Sin argumentos devolvemos false
      }
      $suma = 0;
      foreach ($numeros as $num) {
          $suma += $num;
      }
      return $suma;
  }
  echo sumaTodos(1, 5, 9); // 15

  // 2) Uso unpacking (spread): expande un array hacia parámetros normales
  function suma(int $a, int $b): int { return $a + $b; }
  $par = [1, 5];
  echo suma(...$par); // Equivale a suma(1, 5) -> 6

  // 3) Ámbito local vs global
  $ciudad = 'Alicante';
  function cambiaLocal(): void {
      $ciudad = 'Elche';      // Variable LOCAL distinta de la externa
      echo "Local: $ciudad ";
  }
  function cambiaGlobal(): void {
      global $ciudad;         // Enlaza explícitamente con la variable global
      $ciudad = 'Elche';
  }
  cambiaLocal();              // Muestra Elche, pero fuera sigue siendo Alicante
  cambiaGlobal();             // Ahora fuera también pasa a valer Elche
  PHP, 'php', 'funciones_ambito_spread.php') ?>
  <div class="callout">
    <strong>Inclusión de archivos y plantillas:</strong> <code>include</code> emite un <em>warning</em> y sigue si falta el archivo; <code>require</code> lanza un error fatal y detiene el script (úsalos con sufijo <code>_once</code> para evitar redeclaraciones). Con <code>include_once 'encabezado.php'</code> puedes crear plantillas reutilizables separando cabecera, cuerpo y pie.
  </div>
</article>

<article class="topic-card" id="u2-math">
  <div class="topic-head">
    <div>
      <span class="topic-badge purple">2.5 · Formato y cálculo</span>
      <h3><code>printf</code> / <code>sprintf</code>, redondeo y constantes matemáticas</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u2-math"> Repasado</label>
  </div>
  <ul>
    <li><strong><code>printf($formato, ...$args)</code></strong> imprime directamente una cadena formateada (<code>%s</code> string, <code>%d</code> entero decimal, <code>%.2f</code> flotante con 2 decimales). <strong><code>sprintf()</code></strong> hace exactamente lo mismo pero <em>devuelve</em> la cadena en lugar de imprimirla.</li>
    <li><strong><code>number_format($num, $dec, $sepDec, $sepMiles)</code></strong> da formato regional legible (ej. <code>1.234,57</code>).</li>
    <li><strong>Redondeo:</strong> <code>abs()</code> (valor absoluto), <code>floor()</code> (hacia abajo), <code>ceil()</code> (hacia arriba) y <code>round($n, $precision)</code> (al más cercano).</li>
    <li><strong>Constantes y aleatorios:</strong> <code>M_PI</code>, <code>M_E</code>, <code>PHP_INT_MAX</code>, <code>pow()</code>, <code>sqrt()</code>, <code>max()</code>/<code>min()</code>, <code>mt_rand($min, $max)</code> (más rápido que <code>rand()</code>).</li>
  </ul>
  <?= renderCode(<<<'PHP'
  <?php
  $num = 33;
  $jugador = 'Larry Bird';
  printf("%s llevaba el número %d\n", $jugador, $num);     // Imprime
  $frase = sprintf("%s llevaba el número %d", $jugador, $num); // Guarda en variable

  $precio = 1234.5678;
  echo number_format($precio, 2, ',', '.'); // "1.234,57"
  echo floor(7.7);  // 7
  echo ceil(7.1);   // 8
  echo round(4.49, 1); // 4.5
  PHP, 'php', 'formato_y_math.php') ?>
</article>
