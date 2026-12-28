/* =========================================================
   app.js — Tema oscuro por defecto, buscador, copiar código,
   filtros/acordeones de ejercicios, scroll spy y progreso.
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
  const root = document.documentElement;
  const themeBtn = document.getElementById("themeToggle");
  const searchInput = document.getElementById("searchInput");
  const sidebar = document.getElementById("sidebar");
  const menuToggle = document.getElementById("menuToggle");
  const progressFill = document.getElementById("progressFill");
  const progressText = document.getElementById("progressText");

  // 1) Resaltado de sintaxis de todos los bloques
  if (window.DWESHighlighter) {
    window.DWESHighlighter.runAll();
  }

  // 2) Tema: MODO OSCURO por defecto
  const savedTheme = localStorage.getItem("dwes_php8_theme") || "dark";
  applyTheme(savedTheme);

  if (themeBtn) {
    themeBtn.addEventListener("click", () => {
      const next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      localStorage.setItem("dwes_php8_theme", next);
      applyTheme(next);
    });
  }

  function applyTheme(theme) {
    root.setAttribute("data-theme", theme);
    if (themeBtn) {
      themeBtn.textContent = theme === "dark" ? "Modo claro" : "Modo oscuro";
      themeBtn.setAttribute("aria-label", theme === "dark" ? "Cambiar a modo claro" : "Cambiar a modo oscuro");
    }
  }

  // 3) Menú lateral móvil
  if (menuToggle && sidebar) {
    menuToggle.addEventListener("click", () => sidebar.classList.toggle("open"));
    document.querySelectorAll(".nav-link").forEach((link) => {
      link.addEventListener("click", () => sidebar.classList.remove("open"));
    });
  }

  // 4) Botones de copiar código
  document.querySelectorAll(".copy-btn").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const block = btn.closest(".code-block");
      const code = block ? block.querySelector("pre code") : null;
      if (!code) return;
      try {
        await navigator.clipboard.writeText(code.textContent || "");
        btn.textContent = "Copiado";
      } catch {
        // Fallback para entornos file:// sin permisos de portapapeles
        const ta = document.createElement("textarea");
        ta.value = code.textContent || "";
        document.body.appendChild(ta);
        ta.select();
        document.execCommand("copy");
        document.body.removeChild(ta);
        btn.textContent = "Copiado";
      }
      setTimeout(() => (btn.textContent = "Copiar"), 1500);
    });
  });

  // 5) Acordeones de ejercicios
  document.querySelectorAll(".exercise-header").forEach((hdr) => {
    hdr.addEventListener("click", () => {
      const card = hdr.closest(".exercise-card");
      if (!card) return;
      const isOpen = card.classList.toggle("open");
      hdr.setAttribute("aria-expanded", String(isOpen));
      const toggleLabel = hdr.querySelector(".ex-toggle");
      if (toggleLabel) toggleLabel.textContent = isOpen ? "Ocultar solución" : "Ver solución";
    });
  });

  // Abrir / cerrar todos los ejercicios visibles
  const exExpandAll = document.getElementById("exExpandAll");
  const exCollapseAll = document.getElementById("exCollapseAll");
  if (exExpandAll) {
    exExpandAll.addEventListener("click", () => {
      document.querySelectorAll(".exercise-card").forEach((card) => {
        if (card.classList.contains("hidden-by-filter") || card.classList.contains("hidden-by-search")) return;
        card.classList.add("open");
        const t = card.querySelector(".ex-toggle");
        if (t) t.textContent = "Ocultar solución";
      });
    });
  }
  if (exCollapseAll) {
    exCollapseAll.addEventListener("click", () => {
      document.querySelectorAll(".exercise-card").forEach((card) => {
        card.classList.remove("open");
        const t = card.querySelector(".ex-toggle");
        if (t) t.textContent = "Ver solución";
      });
    });
  }

  // 6) Filtro por bloque en ejercicios
  const filterTabs = Array.from(document.querySelectorAll(".filter-tab"));
  const exerciseCards = Array.from(document.querySelectorAll(".exercise-card"));
  filterTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      filterTabs.forEach((t) => t.classList.remove("active"));
      tab.classList.add("active");
      const group = tab.dataset.filter || "all";
      exerciseCards.forEach((card) => {
        const match = group === "all" || card.dataset.group === group;
        card.classList.toggle("hidden-by-filter", !match);
        card.style.display = match && !card.classList.contains("hidden-by-search") ? "" : "none";
      });
    });
  });

  // 7) Buscador en vivo sobre temas y ejercicios
  const topicCards = Array.from(document.querySelectorAll(".topic-card"));
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      const q = searchInput.value.trim().toLowerCase();
      topicCards.forEach((card) => {
        const show = !q || card.textContent.toLowerCase().includes(q);
        card.classList.toggle("hidden-by-search", !show);
      });
      exerciseCards.forEach((card) => {
        const show = !q || card.textContent.toLowerCase().includes(q);
        card.classList.toggle("hidden-by-search", !show);
        const hiddenByFilter = card.classList.contains("hidden-by-filter");
        card.style.display = show && !hiddenByFilter ? "" : "none";
      });
    });
  }

  // 8) Progreso de estudio con checkboxes
  const checks = Array.from(document.querySelectorAll(".topic-check"));
  let doneMap = {};
  try {
    doneMap = JSON.parse(localStorage.getItem("dwes_php8_progress") || "{}");
  } catch {
    doneMap = {};
  }

  function updateProgress() {
    const total = checks.length;
    const done = checks.filter((c) => c.checked).length;
    const pct = total ? Math.round((done / total) * 100) : 0;
    if (progressFill) progressFill.style.width = `${pct}%`;
    if (progressText) progressText.textContent = `${done} / ${total} temas (${pct}%)`;
  }

  checks.forEach((chk) => {
    const key = chk.dataset.topic || "";
    if (key && doneMap[key]) chk.checked = true;
    chk.addEventListener("change", () => {
      if (key) doneMap[key] = chk.checked;
      localStorage.setItem("dwes_php8_progress", JSON.stringify(doneMap));
      updateProgress();
    });
  });
  updateProgress();

  // 9) Scroll Spy en sidebar
  const navLinks = Array.from(document.querySelectorAll(".nav-link"));
  const sections = navLinks
    .map((l) => document.getElementById((l.getAttribute("href") || "").replace("#", "")))
    .filter(Boolean);

  if ("IntersectionObserver" in window && sections.length) {
    const obs = new IntersectionObserver(
      (entries) => {
        const visible = entries.filter((e) => e.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio);
        if (!visible.length) return;
        const id = visible[0].target.id;
        navLinks.forEach((l) => l.classList.toggle("active", l.getAttribute("href") === `#${id}`));
      },
      { rootMargin: "-20% 0px -65% 0px", threshold: [0.05, 0.25, 0.5] }
    );
    sections.forEach((s) => obs.observe(s));
  }
});
