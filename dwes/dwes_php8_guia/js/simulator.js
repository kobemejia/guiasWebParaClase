/* =========================================================
   simulator.js — Simulador educativo de Cookies y Sesiones
   Emula las cabeceras HTTP Set-Cookie / Cookie y $_SESSION
   sin necesidad de servidor real cuando se abre index.html.
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
  const simRoot = document.getElementById("cookieSessionSim");
  if (!simRoot) return;

  // Estado simulado del navegador (cliente) y del servidor PHP
  const clientCookies = new Map();
  let serverSessions = new Map();
  let currentSessionId = null;

  const cookieDump = document.getElementById("simCookieDump");
  const sessionDump = document.getElementById("simSessionDump");
  const serverDump = document.getElementById("simServerDump");
  const httpLog = document.getElementById("simHttpLog");

  const nowStr = () => new Date().toLocaleTimeString("es-ES", { hour12: false });

  function logLine(msg) {
    if (!httpLog) return;
    const line = `[${nowStr()}] ${msg}`;
    httpLog.textContent = (httpLog.textContent ? httpLog.textContent + "\n" : "") + line;
    httpLog.scrollTop = httpLog.scrollHeight;
  }

  function randomSid() {
    const chars = "abcdefghijklmnopqrstuvwxyz0123456789";
    let out = "";
    for (let i = 0; i < 24; i++) out += chars[Math.floor(Math.random() * chars.length)];
    return out;
  }

  function formatPhpArray(obj) {
    const entries = Object.entries(obj);
    if (!entries.length) return "array(0) {\n}";
    let out = `array(${entries.length}) {\n`;
    for (const [k, v] of entries) {
      out += `  ["${k}"] => "${String(v)}"\n`;
    }
    return out + "}";
  }

  function render() {
    // Limpiar cookies expiradas
    const nowSec = Math.floor(Date.now() / 1000);
    for (const [k, meta] of clientCookies.entries()) {
      if (meta.expires !== null && meta.expires <= nowSec) {
        clientCookies.delete(k);
        logLine(`BROWSER: Cookie '${k}' expirada y eliminada.`);
      }
    }

    const cookieObj = {};
    for (const [k, meta] of clientCookies.entries()) {
      cookieObj[k] = `${meta.value}` + (meta.httpOnly ? " (HttpOnly)" : "") + (meta.sameSite ? ` [SameSite=${meta.sameSite}]` : "");
    }
    if (cookieDump) cookieDump.textContent = "$_COOKIE =\n" + formatPhpArray(cookieObj);

    const activeSid = clientCookies.get("PHPSESSID")?.value || null;
    if (activeSid && serverSessions.has(activeSid)) {
      if (sessionDump) {
        sessionDump.textContent = `session_id(): "${activeSid}"\n$_SESSION =\n` + formatPhpArray(serverSessions.get(activeSid));
      }
    } else {
      if (sessionDump) sessionDump.textContent = "Sesión inactiva (ejecuta session_start())";
    }

    if (serverDump) {
      if (serverSessions.size === 0) {
        serverDump.textContent = "/tmp/sess_* (vacío — sin archivos de sesión)";
      } else {
        let txt = "";
        for (const [sid, data] of serverSessions.entries()) {
          txt += `sess_${sid.slice(0, 10)}... => ${JSON.stringify(data)}\n`;
        }
        serverDump.textContent = txt.trim();
      }
    }
  }

  // Botón: crear / actualizar cookie
  const btnSetCookie = document.getElementById("simSetCookieBtn");
  if (btnSetCookie) {
    btnSetCookie.addEventListener("click", () => {
      const name = (document.getElementById("simCookieName")?.value || "").trim();
      const val = document.getElementById("simCookieValue")?.value || "";
      const ttl = parseInt(document.getElementById("simCookieTtl")?.value || "3600", 10);
      const httpOnly = !!document.getElementById("simCookieHttpOnly")?.checked;
      const sameSite = document.getElementById("simCookieSameSite")?.value || "Lax";
      if (!name) return;

      const expires = ttl > 0 ? Math.floor(Date.now() / 1000) + ttl : null;
      clientCookies.set(name, { value: val, expires, httpOnly, sameSite });
      const expLabel = ttl > 0 ? `Max-Age=${ttl}; ` : "";
      const hoLabel = httpOnly ? "HttpOnly; " : "";
      logLine(`PHP -> CLIENT  Set-Cookie: ${name}=${encodeURIComponent(val)}; ${expLabel}${hoLabel}SameSite=${sameSite}; Path=/`);
      render();
    });
  }

  // Botón: borrar cookie
  const btnDelCookie = document.getElementById("simDelCookieBtn");
  if (btnDelCookie) {
    btnDelCookie.addEventListener("click", () => {
      const name = (document.getElementById("simCookieName")?.value || "").trim();
      if (!name || !clientCookies.has(name)) {
        logLine(`INFO: No existe la cookie '${name}'.`);
        return;
      }
      clientCookies.delete(name);
      logLine(`PHP -> CLIENT  Set-Cookie: ${name}=; Expires=Thu, 01 Jan 1970 00:00:00 GMT; Path=/`);
      render();
    });
  }

  // Botón: session_start()
  const btnSessStart = document.getElementById("simSessStartBtn");
  if (btnSessStart) {
    btnSessStart.addEventListener("click", () => {
      const existing = clientCookies.get("PHPSESSID")?.value;
      if (existing && serverSessions.has(existing)) {
        currentSessionId = existing;
        logLine(`CLIENT -> PHP  Cookie: PHPSESSID=${existing.slice(0, 12)}... (sesión reanudada)`);
      } else {
        currentSessionId = randomSid();
        serverSessions.set(currentSessionId, {});
        clientCookies.set("PHPSESSID", { value: currentSessionId, expires: null, httpOnly: true, sameSite: "Lax" });
        logLine(`PHP -> CLIENT  Set-Cookie: PHPSESSID=${currentSessionId.slice(0, 12)}...; HttpOnly; SameSite=Lax`);
      }
      render();
    });
  }

  // Botón: guardar clave/valor en $_SESSION
  const btnSessSet = document.getElementById("simSessSetBtn");
  if (btnSessSet) {
    btnSessSet.addEventListener("click", () => {
      const key = (document.getElementById("simSessKey")?.value || "").trim();
      const val = document.getElementById("simSessVal")?.value || "";
      const activeSid = clientCookies.get("PHPSESSID")?.value;
      if (!activeSid || !serverSessions.has(activeSid)) {
        logLine("WARNING: Llama primero a session_start() antes de escribir en $_SESSION.");
        return;
      }
      if (!key) return;
      serverSessions.get(activeSid)[key] = val;
      logLine(`PHP SERVER: $_SESSION["${key}"] = "${val}" guardado en sess_${activeSid.slice(0, 10)}...`);
      render();
    });
  }

  // Botón: session_regenerate_id(true)
  const btnSessRegen = document.getElementById("simSessRegenBtn");
  if (btnSessRegen) {
    btnSessRegen.addEventListener("click", () => {
      const oldSid = clientCookies.get("PHPSESSID")?.value;
      if (!oldSid || !serverSessions.has(oldSid)) {
        logLine("WARNING: No hay sesión activa que regenerar.");
        return;
      }
      const data = { ...serverSessions.get(oldSid) };
      serverSessions.delete(oldSid);
      const newSid = randomSid();
      serverSessions.set(newSid, data);
      clientCookies.set("PHPSESSID", { value: newSid, expires: null, httpOnly: true, sameSite: "Lax" });
      currentSessionId = newSid;
      logLine(`SECURITY: session_regenerate_id(true) -> ID antiguo eliminado; nuevo PHPSESSID=${newSid.slice(0, 12)}...`);
      render();
    });
  }

  // Botón: cierre seguro de sesión (logout)
  const btnSessDestroy = document.getElementById("simSessDestroyBtn");
  if (btnSessDestroy) {
    btnSessDestroy.addEventListener("click", () => {
      const oldSid = clientCookies.get("PHPSESSID")?.value;
      if (oldSid) serverSessions.delete(oldSid);
      clientCookies.delete("PHPSESSID");
      currentSessionId = null;
      logLine("LOGOUT: $_SESSION = [], cookie PHPSESSID expirada y session_destroy() completado.");
      render();
    });
  }

  logLine("Simulador listo. Crea una cookie o inicia sesión con session_start().");
  render();
});
