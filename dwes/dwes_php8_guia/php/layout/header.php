<?php
declare(strict_types=1);
/** @var array $ramasMapaMental */
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h(APP_TITLE) ?></title>
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/layout.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/syntax.css">
</head>
<body>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <span class="brand-badge">PHP8</span>
      <div>
        <h1>DWES · Guía PHP 8</h1>
        <small>Proyecto modular separado</small>
      </div>
    </div>

    <input type="search" id="searchInput" class="search-box" placeholder="Buscar tema, función o ejercicio...">

    <div class="progress-card">
      <div class="progress-meta">
        <span>Progreso de estudio</span>
        <strong id="progressText">0 / 0 temas</strong>
      </div>
      <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
    </div>

    <div class="nav-group">
      <div class="nav-group-title">Inicio rápido</div>
      <a class="nav-link" href="#mapa-mental">Mapa Mental del Temario</a>
    </div>

    <?php foreach ($ramasMapaMental as $rama): ?>
      <div class="nav-group">
        <div class="nav-group-title"><?= h($rama['titulo']) ?></div>
        <?php foreach ($rama['hojas'] as $hoja): ?>
          <a class="nav-link" href="<?= h($hoja['href']) ?>"><?= h($hoja['texto']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="topbar-left">
        <button class="menu-btn" id="menuToggle" type="button">Menú</button>
        <span class="topbar-title">DWES · PHP 8 — Teoría comentada, Cookies/Sesiones y Ejercicios</span>
      </div>
      <div class="topbar-actions">
        <button class="btn btn-sm" id="themeToggle" type="button">Modo claro</button>
      </div>
    </header>

    <div class="content">
      <section class="hero">
        <span class="hero-eyebrow">Desarrollo Web en Entorno Servidor · PHP 8</span>
        <h2>Guía interactiva de DWES con código comentado y ejercicios resueltos</h2>
        <p>Consulta el temario completo desde el mapa mental inicial, repasa cada función con explicaciones paso a paso, prueba el simulador de Cookies y Sesiones, y revisa o ejecuta los archivos reales PHP organizados por carpetas.</p>
        <div class="hero-stats">
          <div class="stat-pill"><strong>4 Unidades</strong><span>Arquitecturas → Cookies/Sesiones</span></div>
          <div class="stat-pill"><strong>25+ Ejercicios</strong><span>Enunciado + solución comentada</span></div>
          <div class="stat-pill"><strong>Videoclub PSR-4</strong><span>Namespaces + excepciones</span></div>
          <div class="stat-pill"><strong>Modo Oscuro</strong><span>Resaltado de color por defecto</span></div>
        </div>
      </section>
