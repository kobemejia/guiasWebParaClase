<?php declare(strict_types=1); ?>
<div class="unit-banner">
  <div>
    <span class="unit-tag">Unidad 3</span>
    <h2>PHP Orientado a Objetos (PHP 8)</h2>
    <p>Promoción de propiedades del constructor, orden de clase, miembros estáticos, herencia, abstractas, métodos mágicos, namespaces y excepciones.</p>
  </div>
</div>

<article class="topic-card" id="u3-clases">
  <div class="topic-head">
    <div>
      <span class="topic-badge green">3.1 · Clases y PHP 8</span>
      <h3>El orden importa y promoción de propiedades del constructor</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u3-clases"> Repasado</label>
  </div>
  <p>En PHP 8 se simplificó radicalmente la declaración de clases mediante la <strong>promoción de propiedades del constructor</strong>: basta añadir la visibilidad (<code>public</code>, <code>protected</code> o <code>private</code>) en los parámetros de <code>__construct()</code> para declarar la propiedad y asignarla automáticamente.</p>
  <div class="grid-2">
    <div>
      <?= renderCode(<<<'PHP'
      <?php
      // Estilo clásico PHP 7 (repetitivo)
      class Punto7 {
          protected float $x;
          protected float $y;
          protected float $z;

          public function __construct(
              float $x = 0.0,
              float $y = 0.0,
              float $z = 0.0
          ) {
              $this->x = $x;
              $this->y = $y;
              $this->z = $z;
          }
      }
      PHP, 'php', 'PHP 7') ?>
    </div>
    <div>
      <?= renderCode(<<<'PHP'
      <?php
      declare(strict_types=1);

      // PHP 8: declara y asigna en un solo paso
      class Punto8 {
          public function __construct(
              protected float $x = 0.0,
              protected float $y = 0.0,
              protected float $z = 0.0,
          ) {}
      }
      PHP, 'php', 'PHP 8') ?>
    </div>
  </div>
  <div class="callout ok">
    <strong>Orden recomendado dentro de una clase PHP:</strong> 1) <code>declare(strict_types=1);</code> → 2) Constantes y propiedades → 3) Constructor <code>__construct()</code> → 4) Getters y setters → 5) Resto de métodos de negocio.
  </div>
</article>

<article class="topic-card" id="u3-herencia">
  <div class="topic-head">
    <div>
      <span class="topic-badge green">3.2 · Reutilización</span>
      <h3>Miembros estáticos, herencia, clases abstractas e interfaces</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u3-herencia"> Repasado</label>
  </div>
  <ul>
    <li><strong>Estáticos (<code>static</code> / <code>::</code>):</strong> pertenecen a la clase (no a un objeto concreto) y su valor se comparte entre todas las instancias. Dentro de la clase se accede con <code>self::$prop</code> o <code>self::CONSTANTE</code>.</li>
    <li><strong>Herencia (<code>extends</code>):</strong> una subclase reutiliza propiedades <code>protected</code>/<code>public</code> y métodos del padre; puede llamar al constructor o método original con <code>parent::__construct()</code> y <code>parent::mostrarResumen()</code>.</li>
    <li><strong>Clases abstractas (<code>abstract class</code>):</strong> no se pueden instanciar directamente con <code>new</code>. Pueden mezclar métodos implementados y métodos <code>abstract</code> que toda hija está obligada a definir.</li>
    <li><strong>Interfaces (<code>interface</code> / <code>implements</code>):</strong> contratos puros con firmas públicas que una clase debe cumplir (una clase solo hereda de una padre, pero puede implementar varias interfaces).</li>
  </ul>
  <?= renderCode(<<<'PHP'
  <?php
  declare(strict_types=1);

  abstract class Producto {
      public function __construct(private string $codigo) {}
      public function getCodigo(): string { return $this->codigo; }

      // Obliga a todas las subclases concretas a implementar este método
      abstract public function mostrarResumen(): void;
  }

  class Tv extends Producto {
      public function __construct(
          string $codigo,
          private int $pulgadas,
          private string $tecnologia,
      ) {
          parent::__construct($codigo); // Inicializa $codigo en la clase padre
      }

      public function mostrarResumen(): void {
          echo "<p>TV {$this->tecnologia} de {$this->pulgadas}\" (Cód: {$this->getCodigo()})</p>";
      }
  }
  PHP, 'php', 'abstracta_y_herencia.php') ?>
</article>

<article class="topic-card" id="u3-magicos">
  <div class="topic-head">
    <div>
      <span class="topic-badge green">3.3 · Magic Methods</span>
      <h3>Métodos mágicos más utilizados en PHP</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u3-magicos"> Repasado</label>
  </div>
  <p>Empiezan siempre por doble guion bajo (<code>__</code>) y PHP los invoca automáticamente ante ciertos eventos del ciclo de vida del objeto:</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Método mágico</th><th>Cuándo se ejecuta</th><th>Uso habitual</th></tr></thead>
      <tbody>
        <tr><td><code>__construct()</code> / <code>__destruct()</code></td><td>Al crear el objeto / al perder todas sus referencias</td><td>Inicializar propiedades / cerrar ficheros o conexiones a BD.</td></tr>
        <tr><td><code>__toString(): string</code></td><td>Al usar el objeto como texto (<code>echo $obj</code>)</td><td>Devolver una representación legible del objeto.</td></tr>
        <tr><td><code>__get($p)</code> / <code>__set($p, $v)</code></td><td>Al leer/escribir una propiedad privada o inexistente</td><td>Interceptar accesos dinámicos (mejor getters/setters explícitos).</td></tr>
        <tr><td><code>__isset($p)</code> / <code>__unset($p)</code></td><td>Al llamar a <code>isset()</code> o <code>unset()</code> sobre propiedades ocultas</td><td>Controlar existencia o borrado de atributos virtuales.</td></tr>
        <tr><td><code>__sleep()</code> / <code>__wakeup()</code></td><td>Al usar <code>serialize()</code> / <code>unserialize()</code></td><td>Elegir qué propiedades se persisten al serializar.</td></tr>
        <tr><td><code>__call()</code> / <code>__callStatic()</code></td><td>Al invocar un método inaccesible o inexistente</td><td>Simular sobrecarga de métodos o proxies.</td></tr>
      </tbody>
    </table>
  </div>
</article>

<article class="topic-card" id="u3-namespaces">
  <div class="topic-head">
    <div>
      <span class="topic-badge green">3.4 · Organización</span>
      <h3>Espacios de nombres (<em>namespaces</em>) y autocarga</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u3-namespaces"> Repasado</label>
  </div>
  <p>Funcionan de forma equivalente a los paquetes en Java y evitan colisiones de nombres entre librerías. Se declaran como <strong>primera instrucción</strong> tras <code>declare(strict_types=1);</code> separando subniveles con barra invertida (<code>\</code>). Recomendación: <strong>un solo namespace por archivo</strong> replicando su ruta en carpetas.</p>
  <ul>
    <li><strong>Acceso sin cualificar:</strong> <code>Producto</code> (busca en el namespace actual).</li>
    <li><strong>Acceso cualificado:</strong> <code>Util\VideoclubException</code> (ruta relativa desde el namespace actual).</li>
    <li><strong>Totalmente cualificado:</strong> <code>\Dwes\ProyectoVideoclub\Dvd</code> (ruta absoluta desde la raíz global).</li>
  </ul>
  <?= renderFileCode('php/ejemplos/namespaces_autoload.php', 'php') ?>
</article>

<article class="topic-card" id="u3-excepciones">
  <div class="topic-head">
    <div>
      <span class="topic-badge green">3.5 · Robustez</span>
      <h3>Gestión de errores, excepciones personalizadas y SPL</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u3-excepciones"> Repasado</label>
  </div>
  <p>PHP permite configurar errores clásicos con <code>error_reporting(E_ALL &amp; ~E_NOTICE)</code>, interceptarlos temporalmente con <code>set_error_handler('miFuncion')</code> y revertir con <code>restore_error_handler()</code>. Sin embargo, para errores lógicos o de negocio se usan <strong>excepciones</strong> mediante <code>try / catch / finally</code> y <code>throw new Exception($mensaje, $codigo)</code>, pudiendo consultar <code>$e-&gt;getMessage()</code> y <code>$e-&gt;getCode()</code>.</p>
  <?= renderFileCode('php/ejemplos/excepciones_spl.php', 'php') ?>
</article>
