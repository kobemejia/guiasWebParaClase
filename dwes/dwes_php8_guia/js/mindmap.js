/* =========================================================
   mindmap.js — Mapa mental interactivo para consulta rápida
   Permite colapsar/expandir ramas y saltar a cada apartado.
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
  const branches = Array.from(document.querySelectorAll(".mm-branch"));
  const expandAllBtn = document.getElementById("mmExpandAll");
  const collapseAllBtn = document.getElementById("mmCollapseAll");
  const statusEl = document.getElementById("mmStatus");

  branches.forEach((branch) => {
    const btn = branch.querySelector(".mm-branch-btn");
    if (!btn) return;
    btn.addEventListener("click", () => {
      branch.classList.toggle("collapsed");
      const expanded = !branch.classList.contains("collapsed");
      btn.setAttribute("aria-expanded", String(expanded));
      updateStatus();
    });
  });

  if (expandAllBtn) {
    expandAllBtn.addEventListener("click", () => {
      branches.forEach((b) => {
        b.classList.remove("collapsed");
        const btn = b.querySelector(".mm-branch-btn");
        if (btn) btn.setAttribute("aria-expanded", "true");
      });
      updateStatus();
    });
  }

  if (collapseAllBtn) {
    collapseAllBtn.addEventListener("click", () => {
      branches.forEach((b) => {
        b.classList.add("collapsed");
        const btn = b.querySelector(".mm-branch-btn");
        if (btn) btn.setAttribute("aria-expanded", "false");
      });
      updateStatus();
    });
  }

  // Al pulsar una hoja del mapa mental, resalta brevemente la tarjeta destino
  document.querySelectorAll(".mm-leaf").forEach((leaf) => {
    leaf.addEventListener("click", () => {
      const targetId = (leaf.getAttribute("href") || "").replace("#", "");
      if (!targetId) return;
      const target = document.getElementById(targetId);
      if (target) {
        target.style.transition = "box-shadow 0.3s ease, border-color 0.3s ease";
        target.style.borderColor = "#38bdf8";
        target.style.boxShadow = "0 0 0 3px rgba(56, 189, 248, 0.25)";
        setTimeout(() => {
          target.style.borderColor = "";
          target.style.boxShadow = "";
        }, 1600);
      }
    });
  });

  function updateStatus() {
    if (!statusEl) return;
    const openCount = branches.filter((b) => !b.classList.contains("collapsed")).length;
    statusEl.textContent = `${openCount} de ${branches.length} ramas expandidas`;
  }

  updateStatus();
});
