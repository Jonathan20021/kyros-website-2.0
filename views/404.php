<?php require_once base_path('views/partials/icons.php'); ?>

<section data-nav-theme="dark" class="relative flex min-h-[82vh] items-center overflow-hidden bg-[#010d23] pt-28 pb-20 text-white">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[920px] px-4 text-center md:px-6">
        <div aria-hidden="true" class="text-display-accent text-[clamp(88px,16vw,172px)] leading-none text-[#8cb8ff]">
            <?= e((string)($code ?? 404)) ?>
        </div>
        <h1 class="mt-2 text-[clamp(28px,4vw,46px)] font-semibold tracking-[-0.02em] text-white">
            <?= e($message ?? 'Página no encontrada') ?>
        </h1>
        <p class="mx-auto mt-4 max-w-[520px] text-[16px] leading-[1.6] text-[#d3d5dd]">
            La ruta que buscas no existe o fue movida. Regresa al inicio o conversa directamente con nuestro equipo de ingeniería.
        </p>
        <div class="mt-9 flex flex-wrap items-center justify-center gap-3.5">
            <?= tw_btn('Volver al inicio', url('/'), 'blue', 'arrow') ?>
            <?= tw_btn('Hablar con ingeniería', url('/contact'), 'white', 'arrow') ?>
        </div>

        <nav class="nf-links" aria-label="Páginas principales">
            <a href="<?= url('/services') ?>"><span>Servicios</span><small>Las seis disciplinas</small></a>
            <a href="<?= url('/proyectos') ?>"><span>Proyectos</span><small>Software en uso</small></a>
            <a href="<?= url('/blog') ?>"><span>Blog</span><small>Ingeniería en producción</small></a>
            <a href="<?= url('/about') ?>"><span>Nosotros</span><small>El equipo</small></a>
        </nav>
    </div>
</section>
