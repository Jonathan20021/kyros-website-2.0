<?php
require_once base_path('views/partials/icons.php');

$plans   = MedicalSiteController::PLANS;
$addons  = MedicalSiteController::ADDONS;
$specs   = MedicalSiteController::SPECIALTIES;
$fx      = Fx::usdToDop();
$formUrl = url('/mi-pagina-medica');
?>

<!-- MEDICAL WEBSITES MIDNIGHT COBALT HERO -->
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
                    <?= icon('stethoscope', 'size-3.5 text-[#7fb0ff]') ?>
                    <span>Consultorios Digitales · Sector Salud</span>
                </span>
                <h1 class="mt-4 text-balance text-white">
                    <span class="block text-[clamp(32px,4.6vw,58px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                        Tus pacientes te buscan en Google.
                    </span>
                    <span class="text-display-accent mt-1 block text-[clamp(38px,5.2vw,66px)] leading-[1.05] text-[#8cb8ff]">
                        Haz que te encuentren primero.
                    </span>
                </h1>
                <p class="mt-5 max-w-[620px] text-[16px] leading-[1.65] text-[#d3d5dd] sm:text-[17.5px]">
                    Sitios web profesionales para médicos, especialistas, odontólogos y centros de salud. Tu trayectoria, tus consultorios, tus ARS y solicitud directa de citas con precio cerrado y entrega desde 7 días.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <?= tw_btn('Solicitar Mi Página', $formUrl . '#form', 'blue', 'arrow') ?>
                    <?= tw_btn('Ver Planes y Precios', '#planes', 'glass', 'arrow') ?>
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
        <?php foreach ([
            ['77%',    'Busca online antes de pedir cita'],
            ['1ro',    'Tu web propia supera directorios'],
            ['7 días', 'Entrega rápida llave en mano'],
            ['24/7',   'Consultorio digital siempre activo'],
        ] as $m): ?>
            <div>
                <div class="text-[clamp(24px,2.5vw,32px)] leading-none tracking-[-0.03em]" style="font-variant-numeric: tabular-nums;"><?= e($m[0]) ?></div>
                <div class="mt-2 leading-snug"><?= e($m[1]) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- BEFORE / AFTER CLINICAL COMPARISON -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title" data-reveal>
                Qué ve un paciente cuando <em>busca tu nombre hoy.</em>
            </h2>
            <p class="ky-lead">
                Lo que el paciente encuentra en esos primeros 30 segundos define si agenda en tu consulta o elige a otro especialista.
            </p>
        </div>

        <div class="med-compare-grid">
            <div data-reveal class="med-compare-col med-compare-col--before">
                <h3 class="med-compare-head">Hoy, sin página médica propia</h3>
                <ul class="mt-6 space-y-3.5 text-[15px] leading-[1.58] text-[#42556f]">
                    <?php foreach ([
                        'Perfiles de directorios antiguos con teléfonos que ya no utilizas',
                        'Ninguna mención clara de tu subespecialidad, formación ni credenciales',
                        'Horarios desactualizados que provocan llegadas fuera de turno',
                        'Pacientes preguntando una y otra vez qué ARS o seguros aceptas',
                        'Otros colegas aparecen primero en Google con foto y botón de cita',
                    ] as $item): ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 grid size-5 shrink-0 place-items-center rounded-full bg-[#dbe4f1] text-[#3d516c]" aria-hidden="true"><?= icon('x', 'size-3') ?></span>
                            <span><?= e($item) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div data-reveal class="med-compare-col med-compare-col--after">
                <h3 class="med-compare-head">Con tu portal médico KYROS</h3>
                <ul class="mt-6 space-y-3.5 text-[15px] font-medium leading-[1.58] text-[#010d23]">
                    <?php foreach ([
                        'Tu nombre, fotografía profesional y trayectoria clínica bajo tu control',
                        'Todos tus consultorios con mapa GPS, piso/suite y horarios reales',
                        'Botón directo a WhatsApp o solicitud de cita sin intermediarios',
                        'Listado claro de ARS, seguros médicos y procedimientos que realizas',
                        'Posicionamiento SEO local para tu especialidad en tu ciudad',
                    ] as $item): ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 grid size-5 shrink-0 place-items-center rounded-full bg-[#0056fb] text-white" aria-hidden="true"><?= icon('check', 'size-3') ?></span>
                            <span><?= e($item) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 6 MEDICAL CAPABILITIES -->
<section id="incluye" data-nav-theme="light" class="ky-surface-tint">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title" data-reveal>
                Pensado para consulta médica, <em>no una plantilla genérica.</em>
            </h2>
            <p class="ky-lead">
                Cada módulo responde a las preguntas reales que hacen tus pacientes antes de confirmar su cita.
            </p>
        </div>

        <div class="svc-cap-grid">
            <?php foreach ([
                ['icon' => 'users',      'title' => 'Perfil Clínico Completo',   'desc' => 'Biografía, especialidad, subespecialidad, exequátur, sociedades médicas y formación académica.'],
                ['icon' => 'map-pin',    'title' => 'Consultorios y Horarios',   'desc' => 'Múltiples sedes con dirección exacta, torre/suite, Google Maps y horarios por día.'],
                ['icon' => 'calendar',   'title' => 'Solicitud de Citas',        'desc' => 'WhatsApp directo a tu asistente o formulario de citas que llega al instante a tu correo.'],
                ['icon' => 'search',     'title' => 'SEO Médico en Google',      'desc' => 'Estructura optimizada para búsquedas de tu especialidad + ciudad y Google Business Profile.'],
                ['icon' => 'smartphone', 'title' => 'Experiencia Móvil Rápida',  'desc' => 'Más del 80% de los pacientes agendan desde su celular: carga instantánea y lectura clara.'],
                ['icon' => 'shield',     'title' => 'Privacidad & SSL',          'desc' => 'Certificado HTTPS, formularios protegidos contra spam y cumplimiento de privacidad.'],
            ] as $f): ?>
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

<!-- MIDNIGHT PRICING CARDS (Preserves DOP / USD Switcher & Plans) -->
<section id="planes" data-nav-theme="dark" data-med-pricing class="ky-surface-dark">
    <div class="ky-wrap">
        <div class="mb-14 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <h2 class="ky-title" style="font-size:clamp(32px,4.2vw,56px);">
                    Elige el plan ideal para <em>tu práctica médica.</em>
                </h2>
                <p class="mt-3 max-w-[54ch] text-[15.5px] text-[#bfd0ec]">
                    Precios transparentes llave en mano con entrega desde 7 días hábiles.
                </p>
            </div>

            <div class="flex flex-col items-start gap-2 lg:items-end">
                <div class="inline-flex rounded-full border border-white/15 bg-white/[0.06] p-1" role="group" aria-label="Moneda">
                    <button type="button" class="rounded-full px-4 py-1.5 text-[13.5px] font-bold transition-colors bg-[#0056fb] text-white" data-cur-btn="DOP" aria-pressed="true">RD$ Pesos</button>
                    <button type="button" class="rounded-full px-4 py-1.5 text-[13.5px] font-bold transition-colors text-[#c8daf8] hover:text-white" data-cur-btn="USD" aria-pressed="false">US$ Dólares</button>
                </div>
                <p class="text-[12.5px] text-[#a9c0e6]" style="font-variant-numeric: tabular-nums;">
                    <span data-cur="DOP">Tasa ref.: US$1 = RD$<?= e(number_format((float) $fx['rate'], 2)) ?></span>
                    <span data-cur="USD" hidden>Facturación disponible con comprobante fiscal en RD$.</span>
                </p>
            </div>
        </div>

        <div class="grid items-stretch gap-7 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($plans as $key => $p): ?>
                <div class="relative flex flex-col justify-between overflow-hidden rounded-[24px] p-7 sm:p-8 <?= $p['popular'] ? 'pricing-card pricing-card--featured' : 'pricing-card border border-white/15' ?>">
                    <?php if ($p['popular']): ?>
                        <span aria-hidden="true" class="pricing-neon pointer-events-none absolute inset-0 rounded-[24px]"></span>
                    <?php endif; ?>
                    <span aria-hidden="true" class="pricing-card-glow pointer-events-none absolute inset-0 opacity-75"></span>

                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-[22px] font-bold tracking-[-0.02em] text-white"><?= e($p['name']) ?></h3>
                            <?php if ($p['popular']): ?>
                                <span class="rounded-full bg-[#0056fb] px-3 py-1 text-[11.5px] font-bold text-white">Más elegido</span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-2 text-[14px] text-[#c2d4f2]"><?= e($p['tagline']) ?></p>

                        <div class="mt-6 flex items-baseline gap-2">
                            <span class="text-[clamp(34px,3.6vw,46px)] font-extrabold leading-none tracking-[-0.03em] text-white" style="font-variant-numeric: tabular-nums;">
                                <span data-cur="DOP"><?= e(MedicalSiteController::formatDop($p['price'])) ?></span>
                                <span data-cur="USD" hidden><?= e(MedicalSiteController::formatUsd($p['price'])) ?></span>
                            </span>
                        </div>
                        <p class="mt-1 text-[13px] text-[#a8bfe4]"><?= e($p['unit']) ?></p>

                        <?php if (!empty($p['price_monthly'])): ?>
                            <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[12.5px] text-[#e4eeff]" style="font-variant-numeric: tabular-nums;">
                                <span>+</span>
                                <strong>
                                    <span data-cur="DOP"><?= e(MedicalSiteController::formatDop($p['price_monthly'])) ?></span>
                                    <span data-cur="USD" hidden><?= e(MedicalSiteController::formatUsd($p['price_monthly'])) ?></span>
                                </strong>
                                <span>/ mes mantenimiento incluido</span>
                            </p>
                        <?php else: ?>
                            <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-emerald-400/15 px-3 py-1 text-[12.5px] font-semibold text-emerald-300">
                                <?= icon('check', 'size-3.5') ?> Sin mensualidad obligatoria
                            </p>
                        <?php endif; ?>

                        <div class="mt-5 flex flex-wrap gap-3 border-y border-white/10 py-3.5 text-[12.5px] text-[#c6d8f6]">
                            <span class="inline-flex items-center gap-1.5"><?= icon('file-text', 'size-3.5 text-[#8cb8ff]') ?> <?= e($p['pages']) ?></span>
                            <span class="inline-flex items-center gap-1.5"><?= icon('clock', 'size-3.5 text-[#8cb8ff]') ?> Entrega en <?= e($p['delivery']) ?></span>
                        </div>

                        <ul class="mt-6 space-y-2.5 text-[14px] text-[#dce8fc]">
                            <?php foreach ($p['features'] as $f): ?>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-[#0056fb]/35 text-[#8cb8ff]" aria-hidden="true"><?= icon('check', 'size-3') ?></span>
                                    <span><?= e($f) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="relative z-10 mt-8">
                        <?= tw_btn('Elegir ' . $p['name'], $formUrl . '?plan=' . $key . '#form', $p['popular'] ? 'blue' : 'white', 'arrow', 'w-full') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Addons -->
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            <?php foreach ($addons as $a): ?>
                <div class="glass-card p-6 sm:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <span class="grid size-11 place-items-center rounded-2xl bg-[#0056fb]/25 text-[#8cb8ff]" aria-hidden="true"><?= icon($a['icon'], 'size-5') ?></span>
                            <div>
                                <h3 class="text-[19px] font-bold text-white"><?= e($a['name']) ?></h3>
                                <p class="text-[13.5px] text-[#b9cde9]"><?= e($a['tagline']) ?></p>
                            </div>
                        </div>
                        <div class="text-right" style="font-variant-numeric: tabular-nums;">
                            <div class="text-[22px] font-bold text-white">
                                <span data-cur="DOP"><?= e(MedicalSiteController::formatDop($a['price'])) ?></span>
                                <span data-cur="USD" hidden><?= e(MedicalSiteController::formatUsd($a['price'])) ?></span>
                            </div>
                            <div class="text-[12px] text-[#a6bde3]"><?= e($a['unit']) ?></div>
                        </div>
                    </div>
                    <ul class="mt-5 grid gap-2 sm:grid-cols-2 text-[13.5px] text-[#d5e3fa]">
                        <?php foreach ($a['features'] as $f): ?>
                            <li class="flex items-center gap-2">
                                <span class="text-[#8cb8ff] shrink-0" aria-hidden="true"><?= icon('check', 'size-3.5') ?></span>
                                <span><?= e($f) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SPECIALTIES & DIRECT BRIEF -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap ky-ledger-grid">
        <div class="ky-ledger-intro">
            <h2 class="ky-title" data-reveal>
                Adaptado a cada rama <em>del sector salud.</em>
            </h2>
            <p>
                Personalizamos estructura, vocabulario clínico y flujo de agendamiento según tu especialidad y tus centros de consulta.
            </p>
            <div class="mt-7">
                <?= tw_btn('Iniciar Mi Solicitud', $formUrl . '#form', 'blue', 'arrow') ?>
            </div>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <?php foreach ($specs as $key => $label): if ($key === 'otra') continue; ?>
                <span class="rounded-full border border-[#c7d6ec] bg-white px-4 py-2 text-[14px] font-semibold text-[#010d23]"><?= e($label) ?></span>
            <?php endforeach; ?>
            <a href="<?= $formUrl ?>#form" class="rounded-full bg-[#e3eeff] px-4 py-2 text-[14px] font-bold text-[#0049d6] transition-colors hover:bg-[#0056fb] hover:text-white">+ Tu especialidad médica</a>
        </div>
    </div>
</section>

<script>
(() => {
  const root = document.querySelector('[data-med-pricing]');
  if (!root) return;
  const btns = [...document.querySelectorAll('[data-cur-btn]')];
  const set = (cur) => {
    document.querySelectorAll('[data-cur]').forEach(el => { el.hidden = el.dataset.cur !== cur; });
    btns.forEach(b => {
      const on = b.dataset.curBtn === cur;
      b.classList.toggle('bg-[#0056fb]', on);
      b.classList.toggle('text-white', on);
      b.classList.toggle('text-[#c8daf8]', !on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  };
  btns.forEach(b => b.addEventListener('click', () => set(b.dataset.curBtn)));
})();
</script>
