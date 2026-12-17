<?php
require_once base_path('views/partials/icons.php');
require_once base_path('views/partials/product-parts.php');

$p = $product;
$slug = $p['slug'];
?>

<!-- PRODUCTO · HÉROE EN EL COLOR DE LA MARCA -->
<section data-nav-theme="dark" class="prod-hero" style="<?= prod_vars($p) ?>">
    <div class="prod-hero__inner">
        <a href="<?= url('/productos') ?>" class="prod-back">
            <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
            <span>Todos los productos</span>
        </a>

        <div class="prod-hero__split">
            <div>
                <div class="prod-hero__id intro" style="--intro-delay:80ms;">
                    <?= prod_icon($p, 'prod-icon--lg') ?>
                    <div>
                        <p class="prod-ch__kind"><?= e($p['kind']) ?></p>
                        <p class="prod-ch__platform"><?= e($p['platform']) ?></p>
                    </div>
                </div>
                <h1 class="prod-hero__title intro" style="--intro-delay:140ms;">
                    <span class="prod-hero__name"><?= e($p['name']) ?></span>
                    <span class="prod-hero__headline"><?= e($p['headline']) ?></span>
                </h1>
            </div>
            <div class="prod-hero__aside intro" style="--intro-delay:220ms;">
                <p class="prod-hero__summary"><?= e($p['summary']) ?></p>
                <div class="prod-hero__ctas">
                    <?= prod_btn($p['cta'], $p['url'], 'accent', true) ?>
                    <?= prod_btn('Hablar con KYROS', url('/hablemos'), 'ghost') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="prod-hero__stage">
        <?= prod_stage($p, true) ?>
    </div>
</section>

<!-- LO QUE HACE -->
<section data-nav-theme="light" class="ky-surface-light prod-what" style="<?= prod_vars($p) ?>">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title">Lo que hace <em><?= e($p['name']) ?>.</em></h2>
            <dl class="prod-spec">
                <div><dt>Tipo</dt><dd><?= e($p['kind']) ?></dd></div>
                <div><dt>Plataforma</dt><dd><?= e($p['platform']) ?></dd></div>
                <div><dt>Sitio</dt><dd><a href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e(prod_host($p)) ?></a></dd></div>
            </dl>
        </div>

        <ul class="prod-features">
            <?php foreach ($p['features'] as [$ft, $fd]): ?>
                <li data-reveal>
                    <span class="prod-features__mark" aria-hidden="true"></span>
                    <h3><?= e($ft) ?></h3>
                    <p><?= e($fd) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- RECORRIDO -->
<?php if (!empty($p['gallery'])): ?>
<section data-nav-theme="dark" class="prod-tour" style="<?= prod_vars($p) ?>" aria-label="Recorrido por <?= e($p['name']) ?>">
    <div class="ky-wrap">
        <h2 class="prod-tour__title">Un recorrido por <em><?= e($p['name']) ?></em></h2>
        <div class="prod-tour__list">
            <?php foreach ($p['gallery'] as $i => [$file, $caption]):
                $img = KyrosProduct::img($slug, $file);
                if (!$img) continue;
            ?>
                <figure class="prod-shot<?= $i % 2 ? ' prod-shot--alt' : '' ?>" data-reveal>
                    <div class="prod-frame">
                        <div class="prod-frame__bar"><span class="prod-frame__dots"><i></i><i></i><i></i></span><span class="prod-frame__url"><?= e(prod_host($p)) ?></span></div>
                        <img src="<?= e($img['src']) ?>" width="<?= $img['w'] ?>" height="<?= $img['h'] ?>" alt="<?= e($p['name'] . ': ' . $caption) ?>" loading="lazy" decoding="async">
                    </div>
                    <figcaption><?= e($caption) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="prod-tour__end">
            <?= prod_btn('Visitar ' . prod_host($p), $p['url'], 'accent', true) ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SIGUIENTE PRODUCTO -->
<?php if ($next): $nh = KyrosProduct::img($next['slug'], 'hero'); ?>
<section data-nav-theme="light" class="ky-surface-tint" aria-label="Siguiente producto">
    <div class="ky-wrap">
        <a class="prod-next group" href="<?= url('/productos/' . $next['slug']) ?>" style="<?= prod_vars($next) ?>">
            <div class="prod-next__text">
                <span class="case-next__label">Siguiente producto <?= icon('arrow-right', 'size-4') ?></span>
                <div class="prod-next__id">
                    <?= prod_icon($next) ?>
                    <h2 class="case-next__title"><?= e($next['name']) ?></h2>
                </div>
                <p class="case-next__desc"><?= e($next['headline']) ?></p>
            </div>
            <?php if ($nh): ?>
                <div class="prod-frame prod-next__shot" aria-hidden="true">
                    <div class="prod-frame__bar"><span class="prod-frame__dots"><i></i><i></i><i></i></span><span class="prod-frame__url"><?= e(prod_host($next)) ?></span></div>
                    <img src="<?= e($nh['src']) ?>" width="<?= $nh['w'] ?>" height="<?= $nh['h'] ?>" alt="" loading="lazy" decoding="async">
                </div>
            <?php endif; ?>
        </a>
        <div class="mt-8 flex justify-center">
            <a href="<?= url('/productos') ?>" class="ky-link prod-all-link">Ver todos los productos <?= icon('arrow-up-right', 'size-5') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>
