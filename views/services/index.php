<?php require_once base_path('views/partials/icons.php'); ?>

<!-- MIDNIGHT COBALT HERO -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="intro tw-badge-dark" style="--intro-delay:80ms;">
            <svg class="size-3.5 text-[#5b9bff]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 6.8L21.5 11l-6.9 2.2L12 20l-2.6-6.8L2.5 11l6.9-2.2L12 2z"/></svg>
            <span>Seis disciplinas integradas</span>
        </span>
        <h1 class="intro mx-auto mt-5 max-w-[880px] text-balance text-white" style="--intro-delay:160ms;">
            <span class="block text-[clamp(34px,5vw,64px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                Un solo equipo
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(40px,5.6vw,72px)] leading-[1.05] text-[#8cb8ff]">
                para tu tecnología
            </span>
        </h1>
        <p class="intro mx-auto mt-5 max-w-[650px] text-[16px] leading-[1.6] text-[#d3d5dd]" style="--intro-delay:240ms;">
            Creamos software y sitios web, protegemos tus redes y damos soporte a tu equipo las 24 horas bajo una sola responsabilidad técnica.
        </p>
        <div class="intro mt-8 flex flex-wrap justify-center gap-3.5" style="--intro-delay:320ms;">
            <?= tw_btn('Solicitar una consulta', url('/hablemos#form'), 'blue', 'phone') ?>
            <?= tw_btn('Ver proyectos', url('/proyectos'), 'glass', 'arrow') ?>
        </div>
    </div>
</section>

<?php partial('service-explorer', ['full' => true]); ?>

<!-- EDITORIAL DIAGNOSTIC & ROADMAP LEDGER -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap ky-ledger-grid">
        <div class="ky-ledger-intro">
            <h2 class="ky-title" data-reveal>
                ¿No sabes por dónde empezar? <em>Lo definimos en 30 minutos.</em>
            </h2>
            <p>
                Revisamos tu arquitectura actual, cuellos de botella y prioridades operativas para entregarte una hoja de ruta clara y cotizada en 48 horas.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-4">
                <?= tw_btn('Agendar diagnóstico', url('/hablemos#form'), 'blue', 'phone') ?>
            </div>
        </div>

        <div class="ky-ledger-list">
            <?php foreach ([
                ['Diagnóstico técnico sin costo', 'Conversación directa de 30 minutos con un arquitecto senior para evaluar sistemas, infraestructura y riesgos actuales.'],
                ['Propuesta cerrada en 48 horas', 'Recibes alcance detallado, cronograma por sprints e inversión fija antes de comprometer recursos.'],
                ['Un solo equipo responsable', 'Coordinamos software, ciberseguridad, redes y mesa de ayuda SLA 24/7 sin fricción entre proveedores externos.'],
            ] as [$stepTitle, $stepDesc]): ?>
                <div data-reveal class="ky-ledger-row">
                    <span class="ky-ledger-check" aria-hidden="true"><?= icon('check', 'size-3.5') ?></span>
                    <div>
                        <h3 class="text-[18px] font-semibold tracking-[-0.02em] text-[#010d23]"><?= e($stepTitle) ?></h3>
                        <p class="mt-1 text-[15px] font-normal leading-[1.6] text-[#455973]"><?= e($stepDesc) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
