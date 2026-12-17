<?php
require_once base_path('views/partials/icons.php');

$displayProjects = $projects ?? [];
?>

<!-- PROJECTS / WORKS MIDNIGHT COBALT HERO (Exact Techwitpro Works Hero) -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="intro inline-flex items-center justify-center gap-2.5 rounded-[71px] border border-white/15 bg-white/[0.06] px-4 py-1.5 text-[14px] font-medium text-white" style="--intro-delay:80ms;">
            <img alt="" width="14" height="14" class="size-[14px]" src="<?= asset('img/tw/badge-star-light.svg') ?>">
            <span>Proyectos de KYROS</span>
        </span>
        <h1 class="intro mx-auto mt-5 max-w-[900px] text-balance text-white" style="--intro-delay:160ms;">
            <span class="block text-[clamp(34px,5.2vw,66px)] font-medium leading-[1.06] tracking-[-0.03em]">
                Software en uso
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(40px,5.8vw,74px)] leading-[1.06] tracking-[-0.04em] text-white">
                en Latinoamérica
            </span>
        </h1>
        <p class="intro mx-auto mt-4 max-w-[650px] text-[16px] leading-[1.6] text-[#d3d5dd] sm:text-[17.5px]" style="--intro-delay:240ms;">
            Conoce las plataformas, tiendas y sitios web que desarrollamos para empresas de salud, tecnología, comercio y servicios financieros.
        </p>
        <div class="intro mt-8 flex justify-center" style="--intro-delay:320ms;">
            <?= tw_btn('Iniciar proyecto', url('/hablemos'), 'blue', 'phone') ?>
        </div>
    </div>
</section>

<?php partial('case-gallery', ['items'=>$displayProjects, 'full'=>true]); ?>

<?php
require_once base_path('views/partials/product-parts.php');
$ownProducts = KyrosProduct::all();
?>
<section data-nav-theme="light" class="ky-surface-light" style="padding-top:0" aria-label="Productos KYROS">
    <div class="ky-wrap">
        <div class="prod-band">
            <div>
                <h2>Y también hacemos <em>nuestros propios productos.</em></h2>
                <p>Nodo, Vela, Ferro, Kydesk y más: apps que KYROS diseña, construye y opera, cada una con su propio espacio.</p>
                <div class="prod-band__icons" aria-hidden="true">
                    <?php foreach ($ownProducts as $op): ?><?= prod_icon($op) ?><?php endforeach; ?>
                </div>
            </div>
            <?= tw_btn('Ver los productos', url('/productos'), 'blue', 'arrow') ?>
        </div>
    </div>
</section>
