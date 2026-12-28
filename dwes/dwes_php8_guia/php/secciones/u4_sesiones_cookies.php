<?php declare(strict_types=1); ?>
<div class="unit-banner">
  <div>
    <span class="unit-tag">Unidad 4 · Guía profunda</span>
    <h2>Sesiones, Cookies y Estado en HTTP</h2>
    <p>Qué son realmente, dónde se guardan, cómo se crean paso a paso con todas sus opciones, seguridad y ejemplos completamente comentados.</p>
  </div>
</div>

<article class="topic-card" id="u4-http">
  <div class="topic-head">
    <div>
      <span class="topic-badge amber">4.1 · Fundamento</span>
      <h3>¿Por qué necesitamos Cookies y Sesiones? (HTTP es <em>stateless</em>)</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u4-http"> Repasado</label>
  </div>
  <p>El protocolo <strong>HTTP no tiene memoria</strong>: cada vez que recargas una página o envías un formulario, el servidor atiende la petición como si fuera la primera vez que ve a ese usuario. Para recordar un carrito, el idioma o si alguien ha iniciado sesión, necesitamos mecanismos de <strong>persistencia de estado</strong>:</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Característica</th><th>Cookie (<code>setcookie</code> / <code>$_COOKIE</code>)</th><th>Sesión (<code>session_start</code> / <code>$_SESSION</code>)</th></tr></thead>
      <tbody>
        <tr><td><strong>Dónde se guardan los datos</strong></td><td>En el <strong>navegador del cliente</strong> (archivo/almacén local).</td><td>En el <strong>servidor</strong> (por defecto en ficheros <code>/tmp/sess_*</code>).</td></tr>
        <tr><td><strong>Qué viaja por red en cada petición</strong></td><td>Todas las cookies del dominio (cabecera <code>Cookie:</code>).</td><td>Solo un identificador aleatorio llamado <code>PHPSESSID</code>.</td></tr>
        <tr><td><strong>Seguridad / manipulación</strong></td><td>El usuario puede leerlas y modificarlas (¡NO guardes roles ni precios!).</td><td>Mucho más segura: el cliente no ve ni edita <code>$_SESSION</code>.</td></tr>
        <tr><td><strong>Duración habitual</strong></td><td>Persistente (días/meses) si indicas <code>expires</code> en el futuro.</td><td>Temporal hasta cerrar navegador o expirar por inactividad.</td></tr>
        <tr><td><strong>Tamaño máximo</strong></td><td>~4 KB por cookie.</td><td>Limitado solo por la memoria/disco del servidor.</td></tr>
        <tr><td><strong>Uso ideal</strong></td><td>Preferencias visuales (tema, idioma), recordatorio de consentimiento.</td><td>Login de usuario, roles/permisos, carritos de compra.</td></tr>
      </tbody>
    </table>
  </div>
</article>

<article class="topic-card" id="u4-cookies">
  <div class="topic-head">
    <div>
      <span class="topic-badge amber">4.2 · Cliente</span>
      <h3>Cookies en profundidad: <code>setcookie()</code>, lectura y borrado</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u4-cookies"> Repasado</label>
  </div>
  <p>Una <strong>cookie</strong> es un pequeño par <code>nombre=valor</code> que el servidor pide al navegador que almacene mediante la cabecera HTTP de respuesta <code>Set-Cookie</code>. A partir de la <strong>siguiente</strong> petición, el navegador la envía automáticamente dentro de la cabecera <code>Cookie</code> y PHP rellena la superglobal <code>$_COOKIE</code>.</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Opción de <code>setcookie()</code></th><th>Qué controla</th><th>Recomendación segura</th></tr></thead>
      <tbody>
        <tr><td><code>expires</code></td><td>Marca Unix (<code>time() + seg</code>) en que caduca. Si vale <code>0</code> muere al cerrar el navegador.</td><td>Para borrar, usa una fecha pasada: <code>time() - 3600</code>.</td></tr>
        <tr><td><code>path</code></td><td>Ruta del dominio donde se enviará la cookie.</td><td><code>'/'</code> para que funcione en toda la web (debe coincidir al borrar).</td></tr>
        <tr><td><code>domain</code></td><td>Subdominio permitido (por defecto el host actual).</td><td>Déjalo vacío salvo que necesites compartir entre subdominios.</td></tr>
        <tr><td><code>secure</code></td><td>Si es <code>true</code>, solo viaja por conexiones cifradas <strong>HTTPS</strong>.</td><td><code>true</code> siempre en producción (o <code>isset($_SERVER['HTTPS'])</code>).</td></tr>
        <tr><td><code>httponly</code></td><td>Bloquea el acceso desde JavaScript (<code>document.cookie</code>).</td><td><code>true</code> siempre que JS no la necesite (mitiga robo por XSS).</td></tr>
        <tr><td><code>samesite</code></td><td>Controla si se envía en peticiones desde otros sitios web.</td><td><code>'Lax'</code> (equilibrio ideal) o <code>'Strict'</code> para zonas críticas.</td></tr>
      </tbody>
    </table>
  </div>
  <div class="callout danger">
    <strong>Dos trampas clásicas con cookies:</strong><br>
    1) <em>Headers already sent:</em> <code>setcookie()</code> debe llamarse <strong>antes</strong> de cualquier <code>echo</code>, espacio en blanco o etiqueta HTML.<br>
    2) <em>No se ve al instante:</em> llamar a <code>setcookie('x', '1')</code> NO actualiza <code>$_COOKIE['x']</code> en esa misma ejecución; estará disponible en la siguiente petición HTTP (por eso suele hacerse <code>header('Location: ...'); exit;</code>).
  </div>
  <?= renderFileCode('php/ejemplos/cookies_basico.php', 'php') ?>
</article>

<article class="topic-card" id="u4-sesiones">
  <div class="topic-head">
    <div>
      <span class="topic-badge amber">4.3 · Servidor</span>
      <h3>Sesiones en profundidad: <code>session_start()</code>, funciones clave y cierre seguro</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u4-sesiones"> Repasado</label>
  </div>
  <p>Una <strong>sesión</strong> crea un almacén privado en el servidor asociado a un único usuario. Cuando ejecutas <code>session_start()</code>, PHP comprueba si el navegador envió la cookie <code>PHPSESSID</code>: si no existe (o no corresponde a ningún archivo), genera un ID aleatorio nuevo y crea un archivo vacío en el servidor; si existe, carga automáticamente los datos previos dentro del array superglobal <code>$_SESSION</code>.</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Función de sesión</th><th>Qué hace exactamente</th></tr></thead>
      <tbody>
        <tr><td><code>session_set_cookie_params([...])</code></td><td>Configura <code>lifetime</code>, <code>secure</code>, <code>httponly</code> y <code>samesite</code> de <code>PHPSESSID</code>. Llamar <strong>antes</strong> de <code>session_start()</code>.</td></tr>
        <tr><td><code>session_start()</code></td><td>Inicia una nueva sesión o reanuda la existente (también debe ir antes de imprimir HTML).</td></tr>
        <tr><td><code>session_id()</code></td><td>Devuelve (o cambia) el identificador actual de sesión.</td></tr>
        <tr><td><code>session_name()</code></td><td>Devuelve el nombre de la cookie de sesión (por defecto <code>PHPSESSID</code>).</td></tr>
        <tr><td><code>session_status()</code></td><td>Indica si está deshabilitada (<code>PHP_SESSION_DISABLED</code>), sin iniciar (<code>NONE</code>) o activa (<code>ACTIVE</code>).</td></tr>
        <tr><td><code>session_regenerate_id(true)</code></td><td>Genera un ID nuevo y <strong>borra el anterior</strong>. Obligatorio justo tras validar un login para evitar <em>Session Fixation</em>.</td></tr>
        <tr><td><code>session_unset()</code></td><td>Vacía las variables en memoria (equivalente a <code>$_SESSION = []</code>).</td></tr>
        <tr><td><code>session_destroy()</code></td><td>Elimina los datos guardados en el servidor (no borra la cookie del navegador por sí sola; hay que expirarla manualmente).</td></tr>
      </tbody>
    </table>
  </div>
  <?= renderFileCode('php/ejemplos/sesiones_login_logout.php', 'php') ?>
</article>

<article class="topic-card" id="u4-simulador">
  <div class="topic-head">
    <div>
      <span class="topic-badge amber">4.4 · Práctica visual</span>
      <h3>Simulador interactivo de Cookies, Sesiones y cabeceras HTTP</h3>
    </div>
    <label class="check-label"><input type="checkbox" class="topic-check" data-topic="u4-simulador"> Repasado</label>
  </div>
  <p>Prueba paso a paso cómo viajan las cabeceras <code>Set-Cookie</code> y <code>Cookie</code> entre el navegador y el servidor PHP sin necesidad de levantar Apache ni PHP.</p>

  <div class="sim-box" id="cookieSessionSim">
    <h4>Panel de simulación HTTP</h4>
    <div class="sim-controls">
      <div class="sim-panel">
        <h5>Cookies (navegador cliente)</h5>
        <div class="sim-row">
          <input id="simCookieName" type="text" value="tema" placeholder="Nombre">
          <input id="simCookieValue" type="text" value="oscuro" placeholder="Valor">
        </div>
        <div class="sim-row">
          <select id="simCookieTtl" title="Tiempo de expiración">
            <option value="0">Sesión (muere al cerrar)</option>
            <option value="15">15 segundos (demo expiración)</option>
            <option value="3600" selected>1 hora (3600 s)</option>
            <option value="86400">1 día</option>
          </select>
          <select id="simCookieSameSite">
            <option value="Lax" selected>SameSite=Lax</option>
            <option value="Strict">SameSite=Strict</option>
            <option value="None">SameSite=None</option>
          </select>
        </div>
        <div class="sim-row" style="align-items:center">
          <label style="font-size:0.82rem;display:flex;align-items:center;gap:0.4rem">
            <input type="checkbox" id="simCookieHttpOnly" checked> HttpOnly
          </label>
        </div>
        <div class="sim-row">
          <button class="btn btn-primary btn-sm" id="simSetCookieBtn" type="button">setcookie()</button>
          <button class="btn btn-danger btn-sm" id="simDelCookieBtn" type="button">Borrar (time()-3600)</button>
        </div>
      </div>

      <div class="sim-panel">
        <h5>Sesión (servidor PHP)</h5>
        <div class="sim-row">
          <button class="btn btn-primary btn-sm" id="simSessStartBtn" type="button">session_start()</button>
          <button class="btn btn-sm" id="simSessRegenBtn" type="button">regenerate_id(true)</button>
          <button class="btn btn-danger btn-sm" id="simSessDestroyBtn" type="button">Logout seguro</button>
        </div>
        <div class="sim-row">
          <input id="simSessKey" type="text" value="usuario" placeholder="Clave $_SESSION">
          <input id="simSessVal" type="text" value="ana" placeholder="Valor">
        </div>
        <div class="sim-row">
          <button class="btn btn-sm" id="simSessSetBtn" type="button">Guardar en $_SESSION</button>
        </div>
      </div>
    </div>

    <div class="sim-state-grid">
      <div>
        <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.25rem">Cabecera enviada por el navegador</div>
        <div class="sim-dump" id="simCookieDump"></div>
      </div>
      <div>
        <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.25rem">Estado activo en PHP</div>
        <div class="sim-dump" id="simSessionDump"></div>
      </div>
      <div>
        <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.25rem">Almacén interno del servidor</div>
        <div class="sim-dump" id="simServerDump"></div>
      </div>
    </div>
    <div class="sim-log" id="simHttpLog"></div>
  </div>
</article>
