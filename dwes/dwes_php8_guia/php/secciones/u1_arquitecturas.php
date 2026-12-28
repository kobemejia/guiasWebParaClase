<?php declare(strict_types=1); ?>
<div class="unit-banner">
  <div>
    <span class="unit-tag">Unidad 1</span>
    <h2>Arquitecturas Web y Patrón MVC</h2>
    <p>Cómo se separan físicamente los servidores, lógicamente las capas de software y cómo organiza PHP el código en Modelo-Vista-Controlador.</p>
  </div>
</div>

<article class="topic-card" id="u1-spa">
  <div class="topic-head">
    <div>
      <span class="topic-badge">1.1 · Modelos de carga</span>
      <h3>Arquitectura tradicional vs SPA (Single Page Application)</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u1-spa"> Repasado</label>
  </div>
  <p>En la <strong>arquitectura tradicional</strong> (como el renderizado clásico en PHP), cada navegación o formulario envía una petición HTTP al servidor y este devuelve una página HTML completa nueva. En una <strong>SPA</strong>, el navegador carga una única página inicial y pide únicamente datos (normalmente JSON) de forma asíncrona para actualizar partes del DOM.</p>
  <div class="grid-2">
    <div class="mini-card">
      <h5>Web tradicional (SSR con PHP)</h5>
      <ul>
        <li>El servidor procesa PHP y devuelve HTML listo para mostrar.</li>
        <li>Excelente para SEO inicial y carga rápida en documentos.</li>
        <li>Cada clic suele provocar recarga completa de página.</li>
      </ul>
    </div>
    <div class="mini-card">
      <h5>SPA (Single Page Application)</h5>
      <ul>
        <li>HTML/JS inicial + peticiones API (JSON) bajo demanda.</li>
        <li>Transiciones fluidas sin parpadeo de recarga completa.</li>
        <li>El backend (PHP/REST) se dedica a negocio y datos.</li>
      </ul>
    </div>
  </div>
</article>

<article class="topic-card" id="u1-capas">
  <div class="topic-head">
    <div>
      <span class="topic-badge">1.2 · Separación de responsabilidades</span>
      <h3>Arquitectura de 3 capas: físicas (<em>tier</em>) vs lógicas (<em>layer</em>)</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u1-capas"> Repasado</label>
  </div>
  <p>Un error habitual es confundir cuántas máquinas hay con cómo está organizado el código. En ingeniería web distinguimos estrictamente entre <strong>tiers</strong> (hardware) y <strong>layers</strong> (software):</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Concepto</th><th>Qué separa</th><th>Capas habituales</th><th>Objetivo principal</th></tr></thead>
      <tbody>
        <tr>
          <td><strong>Tier (Capa física)</strong></td>
          <td>Elementos hardware separados en red (pueden agruparse en <em>cluster</em>)</td>
          <td>1. Servidor Web<br>2. Servidor de Aplicaciones<br>3. Servidor de Base de Datos</td>
          <td>Seguridad perimetral (firewalls/VPN), tolerancia a fallos y escalabilidad horizontal.</td>
        </tr>
        <tr>
          <td><strong>Layer (Capa lógica)</strong></td>
          <td>Módulos de código según su responsabilidad funcional</td>
          <td>1. Presentación (UI/HTML/CSS)<br>2. Negocio / Aplicación / Proceso<br>3. Datos / Persistencia (SQL/PDO)</td>
          <td>Mantenibilidad, reutilización y libertad de tecnologías por capa.</td>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="callout ok">
    <strong>No confundir capas con servidores:</strong> En producción se colocan varios servidores idénticos dentro de una misma capa física (un <em>cluster</em>) para repartir carga y tolerar caídas sin añadir una nueva "capa".
  </div>
</article>

<article class="topic-card" id="u1-mvc">
  <div class="topic-head">
    <div>
      <span class="topic-badge">1.3 · Arquitectura MVC</span>
      <h3>Patrón Modelo-Vista-Controlador</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u1-mvc"> Repasado</label>
  </div>
  <p><strong>MVC</strong> separa los datos y la lógica de negocio de la interfaz de usuario y de la coordinación de peticiones. Así el código es más fácil de probar, mantener y reutilizar entre varios desarrolladores.</p>
  <div class="flow-strip">
    <span class="flow-step">Usuario</span><span class="flow-arrow">→</span>
    <span class="flow-step">Controlador</span><span class="flow-arrow">⇄</span>
    <span class="flow-step">Modelo (BD / Lógica)</span><span class="flow-arrow">→</span>
    <span class="flow-step">Vista (HTML)</span><span class="flow-arrow">→</span>
    <span class="flow-step">Navegador</span>
  </div>
  <div class="grid-3">
    <div class="mini-card">
      <h5>Modelo</h5>
      <p>Representa los datos y gestiona todos los accesos a ellos (consultas y actualizaciones en base de datos). Solo se accede a través del controlador.</p>
    </div>
    <div class="mini-card">
      <h5>Controlador</h5>
      <p>Recibe las acciones del usuario (GET/POST), solicita información o cambios al modelo y prepara los datos que entregará a la vista.</p>
    </div>
    <div class="mini-card">
      <h5>Vista</h5>
      <p>Muestra visualmente la información recibida del controlador (plantillas HTML/PHP) y ofrece enlaces/formularios que generan nuevas peticiones.</p>
    </div>
  </div>
</article>
