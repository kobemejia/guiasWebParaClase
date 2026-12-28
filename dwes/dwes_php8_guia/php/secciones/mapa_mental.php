<?php
declare(strict_types=1);
/** @var array $ramasMapaMental */
?>
<section class="mindmap-section" id="mapa-mental">
  <div class="mindmap-header">
    <div>
      <h3>Mapa mental del temario</h3>
      <p>Pulsa cualquier rama para plegarla o despliega un apartado para saltar directamente a su explicación.</p>
    </div>
    <div style="display:flex;gap:0.45rem;flex-wrap:wrap">
      <button class="btn btn-sm" id="mmExpandAll" type="button">Expandir todo</button>
      <button class="btn btn-sm" id="mmCollapseAll" type="button">Colapsar todo</button>
    </div>
  </div>

  <div class="mindmap-stage">
    <div class="mm-root-wrap">
      <div class="mm-root">DWES · PHP 8</div>
      <div class="mm-branches">
        <?php foreach ($ramasMapaMental as $rama): ?>
          <div class="mm-branch" style="--branch-color: <?= h($rama['color']) ?>">
            <button class="mm-branch-btn" type="button" aria-expanded="true">
              <span><?= h($rama['titulo']) ?></span>
              <span class="mm-chevron">▼</span>
            </button>
            <div class="mm-leaves">
              <?php foreach ($rama['hojas'] as $hoja): ?>
                <a class="mm-leaf" href="<?= h($hoja['href']) ?>"><?= h($hoja['texto']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="mindmap-detail">
    <span id="mmStatus">5 de 5 ramas expandidas</span>
    <span>Atajo: usa el buscador lateral para filtrar por nombre de función (ej. <code>setcookie</code>, <code>array_keys</code>, <code>instanceof</code>).</span>
  </div>
</section>
