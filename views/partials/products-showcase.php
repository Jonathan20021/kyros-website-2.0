<?php
/**
 * Portada · vitrina de productos KYROS.
 * Pestañas accesibles (role=tablist) que avanzan solas; cada producto tiñe la
 * sección con su color de marca. JS: assets/js/kyros-products.js.
 * Sin JS se ve el primer producto y las pestañas son enlaces normales.
 */
require_once base_path('views/partials/product-parts.php');
$kx = KyrosProduct::all();
if (!$kx) return;
$first = $kx[0];

/** Palabras enmascaradas que suben al activar el panel. */
$words = function (string $text, int $base = 0): string {
    $out = '';
    foreach (preg_split('/\s+/u', trim($text)) as $i => $w) {
        $out .= '<span class="kx-w"><span style="--d:' . ($base + $i * 55) . 'ms">' . e($w) . '</span></span> ';
    }
    return rtrim($out);
};
?>
<section id="apps" class="kx" data-kx data-nav-theme="dark" aria-labelledby="kx-title" style="<?= prod_vars($first) ?>">
    <div class="kx__sky" aria-hidden="true"></div>
    <div class="kx__glow" aria-hidden="true"></div>

    <div class="ky-wrap kx__wrap">
        <div class="kx__head">
            <h2 id="kx-title" class="ky-title" data-reveal>Productos <em>hechos en KYROS.</em></h2>
            <div class="kx__intro" data-reveal style="--reveal-delay:120ms">
                <p>Además de construir para nuestros clientes, diseñamos, construimos y operamos nuestras propias apps: de escritorio y en la nube.</p>
                <a class="ky-link" href="<?= url('/productos') ?>">Ver todos los productos <?= icon('arrow-up-right', 'size-5') ?></a>
            </div>
        </div>

        <div class="kx__bar-row" data-reveal style="--reveal-delay:180ms">
            <p class="kx__hint">Elige una app o deja que pasen solas.</p>
            <button type="button" class="kx__toggle" data-kx-toggle aria-pressed="false" aria-controls="kx-tabs">
                <span class="kx__toggle-icon" aria-hidden="true"></span><span data-kx-toggle-label>Pausar</span>
            </button>
        </div>

        <div class="kx__tabs" id="kx-tabs" role="tablist" aria-label="Productos KYROS" data-reveal style="--reveal-delay:200ms">
            <?php foreach ($kx as $i => $p): ?>
                <a class="kx__tab" role="tab" id="kx-tab-<?= e($p['slug']) ?>" href="<?= url('/productos/' . $p['slug']) ?>"
                   aria-controls="kx-panel-<?= e($p['slug']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"
                   style="<?= prod_vars($p) ?>" data-slug="<?= e($p['slug']) ?>" data-tone="<?= e($p['tone']) ?>" data-accent="<?= e($p['accent']) ?>" data-ink="<?= e($p['ink']) ?>">
                    <?= prod_icon($p) ?>
                    <span class="kx__tab-name"><?= e($p['name']) ?></span>
                    <span class="kx__bar" aria-hidden="true"><i></i></span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="kx__panels">
            <?php foreach ($kx as $i => $p): ?>
                <div class="kx__panel<?= $i === 0 ? ' is-first' : '' ?>" role="tabpanel" id="kx-panel-<?= e($p['slug']) ?>" aria-labelledby="kx-tab-<?= e($p['slug']) ?>" style="<?= prod_vars($p) ?>">
                    <div class="kx__text">
                        <p class="kx__kind"><span><?= e($p['kind']) ?></span><span class="kx__platform"><?= e($p['platform']) ?></span></p>
                        <h3 class="kx__name"><?= $words($p['name']) ?></h3>
                        <p class="kx__headline"><?= $words($p['headline'], 140) ?></p>
                        <p class="kx__summary"><?= e($p['summary']) ?></p>
                        <ul class="kx__features">
                            <?php foreach (array_slice($p['features'], 0, 3) as $j => [$ft]): ?>
                                <li style="--d:<?= 420 + $j * 70 ?>ms"><?= icon('check', 'size-4') ?><span><?= e($ft) ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="kx__ctas">
                            <?= prod_btn('Conocer ' . $p['name'], url('/productos/' . $p['slug'])) ?>
                            <a class="prod-link" href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e(prod_host($p)) ?> <?= icon('arrow-up-right', 'size-4') ?></a>
                        </div>
                    </div>
                    <div class="kx__stage" data-kx-tilt>
                        <?= prod_stage($p) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
