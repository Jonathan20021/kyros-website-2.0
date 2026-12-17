<?php
require_once base_path('views/partials/icons.php');

// Preserve only the authored italic accent inside $service['title'] as <em class="svc-hero__em">.
$heroTitleHtml = preg_replace_callback(
    '/<span\b[^>]*>(.*?)<\/span>/is',
    fn(array $m): string => '[[EM_OPEN]]' . strip_tags($m[1]) . '[[EM_CLOSE]]',
    (string) ($service['title'] ?? '')
);
$heroTitleHtml = e(strip_tags((string) $heroTitleHtml));
$heroTitleHtml = str_replace(
    ['[[EM_OPEN]]', '[[EM_CLOSE]]'],
    ['<em class="svc-hero__em">', '</em>'],
    $heroTitleHtml
);
?>

<!-- SERVICE DETAIL MIDNIGHT HERO -->
<section id="svc-hero" data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6">
        <a href="<?= url('/services') ?>" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.05] px-4 py-1.5 text-[13px] font-medium text-[#d7e5ff] transition-colors hover:bg-white/10 hover:text-white">
            <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
            <span>Todos los servicios</span>
        </a>

        <div class="mt-8 grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="tw-badge-dark">
                    <?= icon($service['icon'], 'size-3.5 text-[#7fb0ff]') ?>
                    <span><?= e($service['eyebrow']) ?></span>
                </span>
                <h1 class="mt-4 text-balance text-[clamp(34px,4.8vw,62px)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
                    <?= $heroTitleHtml ?>
                </h1>
                <p class="mt-5 max-w-[620px] text-[16px] leading-[1.65] text-[#d3d5dd] sm:text-[17.5px]">
                    <?= e($service['intro']) ?>
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <?= tw_btn('Solicitar propuesta', url('/hablemos#form'), 'blue', 'phone') ?>
                    <?= tw_btn('Ver qué incluye', '#features', 'glass', 'arrow') ?>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="instrument" aria-hidden="true">
                    <span class="instrument-orbit"></span><span class="instrument-orbit"></span><span class="instrument-orbit"></span>
                    <img src="<?= e(asset('plates/' . basename(current_path()) . '.webp')) ?>" alt="" width="512" height="512">
                </div>
            </div>
        </div>
    </div>

    <div class="service-metrics ky-wrap">
        <?php foreach ($service['hero_metrics'] as $m): ?>
            <div>
                <div class="text-[clamp(26px,2.6vw,34px)] leading-none tracking-[-0.03em]" style="font-variant-numeric: tabular-nums;"><?= e($m[0]) ?></div>
                <div class="mt-2 leading-snug"><?= e($m[1]) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CAPABILITY MATRIX -->
<section id="features" data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title" data-reveal>
                Qué incluye <em>el servicio.</em>
            </h2>
            <p class="ky-lead">
                Ejecutado íntegramente por nuestro equipo senior, con métricas verificables, documentación clara y responsabilidad directa.
            </p>
        </div>

        <div class="svc-cap-grid">
            <?php foreach ($service['features'] as $f): ?>
                <article data-reveal class="svc-cap-item">
                    <span class="svc-cap-icon" aria-hidden="true">
                        <?= icon($f['icon'], 'size-5') ?>
                    </span>
                    <h3 class="svc-cap-title"><?= e($f['title']) ?></h3>
                    <p class="svc-cap-desc"><?= e($f['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DELIVERABLES SPECIFICATION LEDGER -->
<?php if (!empty($service['deliverables'])): ?>
<section data-nav-theme="light" class="ky-surface-tint">
    <div class="ky-wrap ky-ledger-grid">
        <div class="ky-ledger-intro">
            <h2 class="ky-title" data-reveal>
                Lo que recibe tu empresa <em>en cada proyecto.</em>
            </h2>
            <p>
                Documentación técnica auditable, arquitectura mantenible y transferencia completa de conocimiento a tu organización.
            </p>
            <a class="ky-link" href="<?= url('/hablemos#form') ?>">
                Solicitar alcance personalizado <?= icon('arrow-up-right', 'size-5') ?>
            </a>
        </div>

        <ul class="ky-ledger-list">
            <?php foreach ($service['deliverables'] as $d): ?>
                <li data-reveal class="ky-ledger-row">
                    <span class="ky-ledger-check" aria-hidden="true">
                        <?= icon('check', 'size-3.5') ?>
                    </span>
                    <span><?= e($d) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<!-- 4-PHASE CHRONOLOGICAL PROCESS -->
<?php if (!empty($service['process'])): ?>
<section data-nav-theme="dark" class="ky-surface-dark">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title" data-reveal>
                Cómo llevamos tu iniciativa <em>a producción real.</em>
            </h2>
            <p class="ky-lead">
                Etapas cortas con avances demostrables, control de riesgos y comunicación directa con ingeniería.
            </p>
        </div>

        <div class="svc-phases">
            <?php foreach ($service['process'] as $p): ?>
                <div data-reveal class="svc-phase">
                    <span class="svc-phase__num">Fase <?= e($p['num']) ?></span>
                    <h3 class="svc-phase__title"><?= e($p['title']) ?></h3>
                    <p class="svc-phase__desc"><?= e($p['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- HAIRLINE FAQ + CARIBE CLOSING MONOLITH -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <?php if (!empty($service['faqs'])): ?>
            <div class="ky-ledger-grid mb-20">
                <div class="ky-ledger-intro">
                    <h2 class="ky-title" data-reveal>
                        Preguntas frecuentes sobre <em><?= e($service['eyebrow']) ?>.</em>
                    </h2>
                    <p>
                        ¿Necesitas validar un requerimiento particular? Escríbenos y un arquitecto senior revisa tu caso hoy mismo.
                    </p>
                    <a class="ky-link" href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener noreferrer">
                        <?= icon('whatsapp', 'size-5') ?> Consultar por WhatsApp
                    </a>
                </div>

                <div class="ky-faq-light">
                    <?php foreach ($service['faqs'] as $fIdx => [$q, $a]): ?>
                        <div data-faq class="<?= $fIdx === 0 ? 'is-open' : '' ?>">
                            <button type="button" data-faq-btn aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
                                <span><?= e($q) ?></span>
                                <span data-faq-icon aria-hidden="true">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </span>
                            </button>
                            <div data-faq-body>
                                <p><?= e($a) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="ky-closing-grid">
            <div class="ky-caribe-panel">
                <h2>
                    ¿Listo para fortalecer tu área de <em><?= e($service['eyebrow']) ?>?</em>
                </h2>
                <p>
                    Agenda una sesión técnica gratuita de 30 minutos y recibe en 48 horas un plan concreto con alcance, tiempos y presupuesto cerrado.
                </p>
                <div class="mt-7 flex flex-wrap gap-3.5">
                    <?= tw_btn('Solicitar propuesta en 48 h', url('/hablemos#form'), 'blue', 'arrow') ?>
                    <?= tw_btn('Contacto directo', url('/contact#form'), 'glass', 'arrow') ?>
                </div>
            </div>

            <div class="ky-related-list">
                <h3 class="ky-related-head">Otras disciplinas de KYROS</h3>
                <div class="ky-related-items">
                    <?php foreach ($service['related'] as $r): ?>
                        <a href="<?= url('/services/' . $r['slug']) ?>" class="ky-related-link">
                            <span class="ky-related-icon" aria-hidden="true">
                                <?= icon($r['icon'], 'size-4') ?>
                            </span>
                            <span><?= e($r['title']) ?></span>
                            <span class="ky-related-arrow" aria-hidden="true">
                                <?= icon('arrow-up-right', 'size-4') ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
