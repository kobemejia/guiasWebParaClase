<?php
declare(strict_types=1);

/**
 * Escapa texto para imprimirlo de forma segura en HTML (previene XSS).
 */
function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Renderiza un bloque de código con cabecera, etiqueta de lenguaje y botón copiar.
 * El resaltado de color se aplica en cliente mediante js/highlighter.js.
 */
function renderCode(string $codigo, string $lang = 'php', string $titulo = 'Código'): string
{
    $codeEsc = h(rtrim($codigo, "\n"));
    $langEsc = h(strtolower($lang));
    $titEsc  = h($titulo);

    return <<<HTML
    <div class="code-block">
      <div class="code-header">
        <div class="code-meta">
          <span class="code-dots"><i></i><i></i><i></i></span>
          <span>{$titEsc}</span>
          <span class="code-lang">{$langEsc}</span>
        </div>
        <button class="copy-btn" type="button">Copiar</button>
      </div>
      <pre><code data-lang="{$langEsc}">{$codeEsc}</code></pre>
    </div>
    HTML;
}

/**
 * Lee un archivo real del repositorio (ejercicios o ejemplos) y lo muestra coloreado.
 */
function renderFileCode(string $rutaRelativa, string $lang = 'php'): string
{
    $rutaCompleta = ROOT_DIR . '/' . ltrim($rutaRelativa, '/');
    if (!is_file($rutaCompleta)) {
        return renderCode("// Archivo no encontrado: {$rutaRelativa}", 'php', $rutaRelativa);
    }
    $contenido = (string) file_get_contents($rutaCompleta);
    return renderCode($contenido, $lang, $rutaRelativa);
}
