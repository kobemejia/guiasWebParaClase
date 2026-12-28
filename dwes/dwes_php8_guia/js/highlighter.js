/* =========================================================
   highlighter.js — Resaltado de sintaxis en UNA SOLA PASADA
   Evita colisiones entre regex y etiquetas <span> generadas.
   Soporta: php, html, bash, sql, json, js, css
   ========================================================= */

window.DWESHighlighter = (() => {
  const esc = (s) =>
    s.replace(/&/g, "&amp;")
     .replace(/</g, "&lt;")
     .replace(/>/g, "&gt;");

  const PHP_KEYWORDS = new Set([
    "declare", "strict_types", "namespace", "use", "as",
    "class", "abstract", "interface", "extends", "implements", "trait",
    "public", "protected", "private", "static", "final", "readonly",
    "const", "function", "return", "new", "clone", "instanceof",
    "if", "elseif", "else", "switch", "case", "default", "break", "continue",
    "for", "foreach", "while", "do", "try", "catch", "finally", "throw",
    "global", "include", "include_once", "require", "require_once", "echo", "print",
    "match", "fn", "yield", "and", "or", "xor", "unset", "isset", "empty", "list", "array"
  ]);

  const PHP_TYPES = new Set([
    "int", "float", "string", "bool", "void", "mixed", "object",
    "iterable", "callable", "never", "self", "parent", "static"
  ]);

  const PHP_CONSTS = new Set([
    "true", "false", "null", "TRUE", "FALSE", "NULL",
    "E_ALL", "E_NOTICE", "E_WARNING", "E_ERROR", "PHP_INT_MAX", "PHP_FLOAT_MAX",
    "M_PI", "M_E", "M_EULER", "M_LN2", "M_LOG2E", "JSON_PRETTY_PRINT", "JSON_UNESCAPED_UNICODE",
    "__DIR__", "__FILE__", "__LINE__", "__CLASS__", "__METHOD__", "__NAMESPACE__",
    "PHP_SESSION_ACTIVE", "PHP_SESSION_NONE", "PHP_SESSION_DISABLED", "PASSWORD_DEFAULT"
  ]);

  // Tokenizer single-pass para PHP
  const PHP_TOKEN_RE = /\/\*[\s\S]*?\*\/|\/\/[^\n]*|#[^\n]*|<\?php|<\?=|\?>|"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|\$[a-zA-Z_]\w*|\b\d+(?:\.\d+)?\b|\b[a-zA-Z_]\w*(?=\s*\()|\b[A-Z][A-Z0-9_]{2,}\b|\b[a-zA-Z_]\w*\b|->|\?->|::|=>|===|!==|==|!=|<=|>=|\.\.\.|&&|\|\|/g;

  function highlightPHP(code) {
    let out = "";
    let lastIndex = 0;

    for (const m of code.matchAll(PHP_TOKEN_RE)) {
      const tok = m[0];
      const idx = m.index;
      if (idx > lastIndex) out += esc(code.slice(lastIndex, idx));

      if (tok.startsWith("/*") || tok.startsWith("//") || (tok.startsWith("#") && !tok.startsWith("#["))) {
        out += `<span class="tok-comment">${esc(tok)}</span>`;
      } else if (tok === "<?php" || tok === "<?=" || tok === "?>") {
        out += `<span class="tok-tag">${esc(tok)}</span>`;
      } else if (tok.startsWith('"') || tok.startsWith("'")) {
        out += `<span class="tok-str">${esc(tok)}</span>`;
      } else if (tok.startsWith("$")) {
        out += `<span class="tok-var">${esc(tok)}</span>`;
      } else if (/^\d/.test(tok)) {
        out += `<span class="tok-num">${esc(tok)}</span>`;
      } else if (tok === "->" || tok === "?->" || tok === "::" || tok === "=>" || tok === "===" || tok === "!==" || tok === "==" || tok === "!=" || tok === "<=" || tok === ">=" || tok === "..." || tok === "&&" || tok === "||") {
        out += `<span class="tok-op">${esc(tok)}</span>`;
      } else if (PHP_KEYWORDS.has(tok)) {
        out += `<span class="tok-kw">${esc(tok)}</span>`;
      } else if (PHP_TYPES.has(tok)) {
        out += `<span class="tok-type">${esc(tok)}</span>`;
      } else if (PHP_CONSTS.has(tok) || /^[A-Z][A-Z0-9_]{2,}$/.test(tok)) {
        out += `<span class="tok-const">${esc(tok)}</span>`;
      } else if (idx + tok.length < code.length && /^\s*\(/.test(code.slice(idx + tok.length))) {
        out += `<span class="tok-fn">${esc(tok)}</span>`;
      } else if (/^[A-Z][a-zA-Z0-9_]*$/.test(tok)) {
        out += `<span class="tok-class">${esc(tok)}</span>`;
      } else {
        out += esc(tok);
      }
      lastIndex = idx + tok.length;
    }

    if (lastIndex < code.length) out += esc(code.slice(lastIndex));
    return out;
  }

  // Tokenizer single-pass para HTML (con bloques <?php ... ?> embebidos)
  const HTML_TOKEN_RE = /<!--[\s\S]*?-->|<\?(?:php|=)[\s\S]*?\?>|<\/?[a-zA-Z][\w:-]*(?:\s+[^<>]*?)?\/?>/g;

  function highlightTagAttributes(tag) {
    const m = tag.match(/^(<\/?[a-zA-Z][\w:-]*)([\s\S]*?)(\/?>)$/);
    if (!m) return esc(tag);
    const [, openName, attrs, closeBracket] = m;
    const coloredAttrs = attrs.replace(
      /([a-zA-Z_:][\w:.-]*)(\s*=\s*)("(?:[^"]*)"|'(?:[^']*)'|[^\s"'>]+)|([a-zA-Z_:][\w:.-]*)/g,
      (full, name, eq, val, boolAttr) => {
        if (boolAttr) return `<span class="tok-attr">${esc(boolAttr)}</span>`;
        return `<span class="tok-attr">${esc(name)}</span>${esc(eq)}<span class="tok-str">${esc(val)}</span>`;
      }
    );
    return `<span class="tok-html-tag">${esc(openName)}</span>${coloredAttrs}<span class="tok-html-tag">${esc(closeBracket)}</span>`;
  }

  function highlightHTML(code) {
    let out = "";
    let lastIndex = 0;
    for (const m of code.matchAll(HTML_TOKEN_RE)) {
      const tok = m[0];
      const idx = m.index;
      if (idx > lastIndex) out += esc(code.slice(lastIndex, idx));
      if (tok.startsWith("<!--")) {
        out += `<span class="tok-comment">${esc(tok)}</span>`;
      } else if (tok.startsWith("<?")) {
        out += highlightPHP(tok);
      } else {
        out += highlightTagAttributes(tok);
      }
      lastIndex = idx + tok.length;
    }
    if (lastIndex < code.length) out += esc(code.slice(lastIndex));
    return out;
  }

  // Bash / terminal
  const BASH_RE = /#[^\n]*|"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|\b(?:php|git|cd|ls|mkdir|composer)\b|--?[a-zA-Z-]+/g;

  function highlightBash(code) {
    let out = "";
    let lastIndex = 0;
    for (const m of code.matchAll(BASH_RE)) {
      const tok = m[0];
      const idx = m.index;
      if (idx > lastIndex) out += esc(code.slice(lastIndex, idx));
      if (tok.startsWith("#")) out += `<span class="tok-comment">${esc(tok)}</span>`;
      else if (tok.startsWith('"') || tok.startsWith("'")) out += `<span class="tok-str">${esc(tok)}</span>`;
      else if (tok.startsWith("-")) out += `<span class="tok-attr">${esc(tok)}</span>`;
      else out += `<span class="tok-fn">${esc(tok)}</span>`;
      lastIndex = idx + tok.length;
    }
    if (lastIndex < code.length) out += esc(code.slice(lastIndex));
    return out;
  }

  function highlightElement(codeEl) {
    if (!codeEl || codeEl.dataset.hlDone === "1") return;
    const raw = codeEl.textContent || "";
    const lang = (codeEl.dataset.lang || "").toLowerCase();

    if (lang === "php") {
      codeEl.innerHTML = highlightPHP(raw);
    } else if (lang === "html" || lang === "phtml") {
      codeEl.innerHTML = highlightHTML(raw);
    } else if (lang === "bash" || lang === "sh") {
      codeEl.innerHTML = highlightBash(raw);
    } else if (raw.includes("<?php") || raw.includes("<?=")) {
      codeEl.innerHTML = raw.trimStart().startsWith("<!DOCTYPE") || raw.trimStart().startsWith("<html")
        ? highlightHTML(raw)
        : highlightPHP(raw);
    }
    codeEl.dataset.hlDone = "1";
  }

  function runAll() {
    document.querySelectorAll("pre code[data-lang], .code-block pre code").forEach(highlightElement);
  }

  return { runAll, highlightElement, highlightPHP, highlightHTML };
})();
