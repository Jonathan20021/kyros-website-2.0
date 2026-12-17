<?php
require_once base_path('views/partials/icons.php');
require_once base_path('views/partials/product-parts.php');

$families = [
    'desktop' => ['Apps de escritorio', 'Herramientas nativas para tu equipo: rápidas, privadas y sin cuentas obligatorias.'],
    'saas'    => ['Plataformas para negocios', 'Software en la nube que operan empresas de República Dominicana y Latinoamérica.'],
];
?>

<!-- PRODUCTOS · HÉROE -->
<section data-nav-theme="dark" class="tw-page-hero prod-hub-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 text-center md:px-6">
        <h1 class="intro mx-auto max-w-[900px] text-balance text-white" style="--intro-delay:120ms;">
            <span class="block text-[clamp(36px,5.4vw,70px)] font-medium leading-[1.04] tracking-[-0.03em]">
                Productos hechos
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(44px,6.2vw,80px)] leading-[1.02] tracking-[-0.04em]">
                en KYROS
            </span>
        </h1>
        <p class="intro mx-auto mt-5 max-w-[640px] text-[16px] leading-[1.6] text-[#d3d5dd] sm:text-[17.5px]" style="--intro-delay:200ms;">
            Además de construir para nuestros clientes, diseñamos y operamos nuestras propias apps: herramientas de escritorio y plataformas para negocios de Latinoamérica.
        </p>

        <nav class="prod-dock intro" style="--intro-delay:300ms;" aria-label="Ir a un producto">
            <?php foreach ($products as $p): ?>
                <a href="#<?= e($p['slug']) ?>" style="<?= prod_vars($p) ?>">
                    <?= prod_icon($p) ?>
                    <span><?= e($p['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<?php $n = 0; foreach ($families as $fam => [$famTitle, $famText]):
    $items = array_values(array_filter($products, fn($p) => $p['family'] === $fam));
    if (!$items) continue;
?>
    <div class="prod-family" data-nav-theme="dark">
        <div class="ky-wrap prod-family__inner">
            <h2 class="prod-family__title"><?= e($famTitle) ?></h2>
            <p class="prod-family__text"><?= e($famText) ?></p>
        </div>
    </div>

    <?php foreach ($items as $p): $n++; ?>
        <section id="<?= e($p['slug']) ?>" data-nav-theme="dark" class="prod-ch<?= $n % 2 === 0 ? ' prod-ch--flip' : '' ?>" style="<?= prod_vars($p) ?>" aria-labelledby="t-<?= e($p['slug']) ?>">
            <div class="ky-wrap prod-ch__grid">
                <div class="prod-ch__text" data-reveal>
                    <div class="prod-ch__id">
                        <?= prod_icon($p) ?>
                        <div>
                            <p class="prod-ch__kind"><?= e($p['kind']) ?></p>
                            <p class="prod-ch__platform"><?= e($p['platform']) ?></p>
                        </div>
                    </div>
                    <h2 id="t-<?= e($p['slug']) ?>" class="prod-ch__name"><?= e($p['name']) ?></h2>
                    <p class="prod-ch__headline"><?= e($p['headline']) ?></p>
                    <p class="prod-ch__summary"><?= e($p['summary']) ?></p>
                    <ul class="prod-ch__features">
                        <?php foreach (array_slice($p['features'], 0, 4) as [$ft]): ?>
                            <li><?= icon('check', 'size-4') ?><span><?= e($ft) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="prod-ch__ctas">
                        <?= prod_btn('Conocer ' . $p['name'], url('/productos/' . $p['slug'])) ?>
                        <a class="prod-link" href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e(prod_host($p)) ?> <?= icon('arrow-up-right', 'size-4') ?></a>
                    </div>
                </div>
                <a class="prod-ch__visual" href="<?= url('/productos/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true">
                    <?= prod_stage($p, $n === 1) ?>
                </a>
            </div>
        </section>
    <?php endforeach; ?>
<?php endforeach; ?>

<!-- A MEDIDA -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <div class="prod-custom">
            <div>
                <h2 class="prod-custom__title">¿Necesitas una app <em>como estas</em> para tu empresa?</h2>
                <p class="prod-custom__text">El mismo equipo que construye y opera estos productos diseña software a medida para tu operación, con propuesta cerrada en 48 horas.</p>
            </div>
            <div class="flex flex-wrap gap-3.5">
                <?= tw_btn('Iniciar proyecto', url('/hablemos'), 'blue', 'arrow') ?>
                <?= tw_btn('Software a medida', url('/services/software-development'), 'outline-dark', 'arrow') ?>
            </div>
        </div>
    </div>
</section>
