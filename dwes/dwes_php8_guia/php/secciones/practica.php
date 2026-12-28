<?php
declare(strict_types=1);
/** @var array $ejercicios */
?>
<div class="unit-banner" id="practica">
  <div>
    <span class="unit-tag">Práctica · Soluciones reales ejecutables</span>
    <h2>Ejercicios resueltos y comentados</h2>
    <p>Cada tarjeta carga directamente el código real desde <code>php/ejercicios/</code>. Filtra por unidad o despliega la solución cuando quieras comprobarla.</p>
  </div>
  <div style="display:flex;gap:0.45rem;flex-wrap:wrap">
    <button class="btn btn-sm" id="exExpandAll" type="button">Abrir soluciones</button>
    <button class="btn btn-sm" id="exCollapseAll" type="button">Cerrar todas</button>
  </div>
</div>

<div class="filter-tabs" role="tablist" aria-label="Filtrar ejercicios por unidad">
  <button class="filter-tab active" data-filter="all" type="button">Todos (<?= count($ejercicios) ?>)</button>
  <button class="filter-tab" data-filter="u2" type="button">U2 · Fundamentos y Arrays</button>
  <button class="filter-tab" data-filter="u3" type="button">U3 · POO PHP 8 (301–314)</button>
  <button class="filter-tab" data-filter="vc" type="button">Proyecto Videoclub</button>
  <button class="filter-tab" data-filter="u4" type="button">U4 · Cookies y Sesiones</button>
</div>

<?php foreach ($ejercicios as $ex): ?>
  <article class="exercise-card" data-group="<?= h($ex['group']) ?>">
    <button class="exercise-header" type="button" aria-expanded="false">
      <div class="exercise-title-wrap">
        <span class="ex-num"><?= h($ex['num']) ?></span>
        <strong><?= h($ex['titulo']) ?></strong>
        <span class="ex-file"><?= h(basename($ex['archivos'][0][0])) ?></span>
      </div>
      <span class="ex-toggle">Ver solución</span>
    </button>
    <div class="exercise-body">
      <div class="exercise-prompt"><strong>Enunciado:</strong> <?= h($ex['enunciado']) ?></div>
      <p class="exercise-note"><strong>Nota clave:</strong> <?= h($ex['nota']) ?></p>
      <?php foreach ($ex['archivos'] as [$ruta, $lang]): ?>
        <?= renderFileCode($ruta, $lang) ?>
      <?php endforeach; ?>
    </div>
  </article>
<?php endforeach; ?>
