<?php require_once base_path('views/partials/icons.php'); ?>

<!-- ABOUT MIDNIGHT HERO -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="intro tw-badge-dark" style="--intro-delay:80ms;">
            <svg class="size-3.5 text-[#5b9bff]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 6.8L21.5 11l-6.9 2.2L12 20l-2.6-6.8L2.5 11l6.9-2.2L12 2z"/></svg>
            <span>Fundada en 2016 · Santo Domingo, RD</span>
        </span>
        <h1 class="intro mx-auto mt-5 max-w-[880px] text-balance text-white" style="--intro-delay:160ms;">
            <span class="block text-[clamp(34px,5vw,64px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                El equipo detrás de
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(40px,5.6vw,72px)] leading-[1.05] text-[#8cb8ff]">
                KYROS Solutions
            </span>
        </h1>
        <p class="intro mx-auto mt-5 max-w-[660px] text-[16px] leading-[1.6] text-[#d3d5dd] sm:text-[17.5px]" style="--intro-delay:240ms;">
            Somos arquitectos de software, especialistas en ciberseguridad e ingenieros de infraestructura construyendo sistemas críticos que operan sin descanso.
        </p>
    </div>
</section>

<!-- MISSION, VISION & ENGINEERING PRINCIPLES -->
<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <div class="ky-closing-grid">
            <div data-reveal class="ky-caribe-panel">
                <h2>
                    Hacer accesible la ingeniería de <em>clase mundial en toda LATAM.</em>
                </h2>
                <p>
                    Diseñamos software, protegemos los datos y mantenemos las redes que permiten a hospitales, centros de atención y empresas financieras operar todos los días bajo una sola responsabilidad técnica.
                </p>
                <div class="mt-7">
                    <?= tw_btn('Iniciar conversación', url('/hablemos#form'), 'blue', 'arrow') ?>
                </div>
            </div>

            <div data-reveal class="flex flex-col justify-between">
                <div>
                    <h2 class="text-[clamp(24px,2.7vw,34px)] font-semibold leading-[1.18] tracking-[-0.03em] text-[#010d23]">
                        Ser la primera llamada <span class="text-display-accent text-[#074ed5]">cuando la operación no puede fallar.</span>
                    </h2>
                    <p class="mt-4 text-[15.5px] leading-[1.65] text-[#455973]">
                        Consolidarnos como el socio de ingeniería y continuidad operativa más confiable de República Dominicana y el Caribe.
                    </p>
                </div>

                <dl class="mt-8 border-t border-[#c6d6ec]">
                    <?php foreach ([
                        ['2016', 'Fundación y sede principal en Santo Domingo, RD'],
                        ['6 áreas', 'Software, ciberseguridad, redes, soporte 24/7, salud y marca'],
                        ['48 horas', 'Entrega de propuestas formales con alcance y plazo cerrado'],
                    ] as [$stat, $desc]): ?>
                        <div class="flex items-baseline justify-between gap-4 border-b border-[#c6d6ec] py-3.5">
                            <dt class="text-[14.5px] text-[#455973]"><?= e($desc) ?></dt>
                            <dd class="shrink-0 text-[16px] font-bold tracking-[-0.02em] text-[#004fdb]" style="font-variant-numeric: tabular-nums;"><?= e($stat) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>

        <!-- 4 CORE PRINCIPLES -->
        <div class="mt-24">
            <div class="ky-section-split">
                <h2 class="ky-title" data-reveal>
                    Cuatro principios que guían <em>cada despliegue.</em>
                </h2>
                <p class="ky-lead">
                    Estándares auditables desde la primera sesión de arquitectura hasta la operación diaria en producción.
                </p>
            </div>

            <div class="about-principles">
                <?php
                $values = [
                    ['code',   'Excelencia técnica',         'Sin atajos ni deuda oculta. Todo sistema que sale a producción lleva estándares auditables y nuestro respaldo directo.'],
                    ['cpu',    'Innovación útil',            'Adoptamos arquitecturas cloud e IA donde aportan retorno real y velocidad operativa, nunca por moda pasajera.'],
                    ['shield', 'Seguridad desde el diseño',  'Cifrado, control de accesos y mentalidad defensiva integrados desde el primer commit hasta el cuarto de servidores.'],
                    ['users',  'Alianza a largo plazo',      'Operamos como parte de tu equipo ejecutivo y técnico, acompañando el crecimiento de tu empresa año tras año.'],
                ];
                foreach ($values as [$glyph, $title, $desc]):
                ?>
                    <article data-reveal class="about-principle">
                        <span class="svc-cap-icon" aria-hidden="true">
                            <?= icon($glyph, 'size-5') ?>
                        </span>
                        <h3 class="mt-4 text-[20px] font-bold tracking-[-0.02em] text-[#010d23]"><?= e($title) ?></h3>
                        <p class="mt-2.5 text-[15px] leading-[1.62] text-[#455973]"><?= e($desc) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- LEADERSHIP & TEAM -->
<section data-nav-theme="light" class="ky-surface-tint">
    <div class="ky-wrap">
        <div class="ky-section-split">
            <h2 class="ky-title" data-reveal>
                Las personas detrás de <em>KYROS Solutions.</em>
            </h2>
            <p class="ky-lead">
                Ingenieros y especialistas senior organizados para entregar resultados verificables desde la primera semana.
            </p>
        </div>

        <!-- Founder Spotlight -->
        <article data-reveal class="rounded-[24px] bg-[#03112b] p-7 text-white shadow-[0_22px_48px_-24px_rgba(7,29,82,0.45)] sm:p-10" style="background-image: radial-gradient(ellipse 65% 80% at 100% 100%, rgba(16, 78, 196, 0.36), transparent 70%);">
            <div class="grid items-center gap-8 md:grid-cols-12">
                <div class="md:col-span-3">
                    <div class="grid aspect-square max-w-[180px] place-items-center rounded-[20px] border border-[#6da7ff]/30 bg-[#07204d] text-[48px] font-bold tracking-[-0.03em] text-[#b4d2ff]">
                        JS
                    </div>
                </div>
                <div class="md:col-span-9">
                    <h3 class="text-[clamp(26px,3.2vw,38px)] font-bold leading-tight tracking-[-0.025em] text-white">
                        Jonathan Sandoval Ferreira
                    </h3>
                    <p class="mt-1.5 text-[14.5px] font-semibold text-[#8cb8ff]">
                        Fundador &amp; CEO · Software Architect · 8+ años
                    </p>
                    <p class="mt-4 max-w-2xl text-[15.5px] leading-[1.65] text-[#c7daf9]">
                        Especialista en arquitectura de software, ciberseguridad e inteligencia artificial aplicada con trayectoria liderando sistemas críticos en el mercado latinoamericano e internacional. Dirige la estrategia técnica y los estándares de calidad en KYROS Solutions.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <?php foreach (['Arquitectura de Software', 'Ciberseguridad', 'IA Aplicada', 'Liderazgo de Ingeniería'] as $t): ?>
                            <span class="rounded-full border border-[#8fbaff]/30 bg-[#0b285e]/70 px-3.5 py-1 text-[12.5px] font-semibold text-[#dceaff]"><?= e($t) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </article>

        <!-- Engineering Leads -->
        <div class="about-leader-grid">
            <?php
            $team = [
                ['AR', 'Ana Rodríguez',  'CTO',              '12+ años', 'Lidera estándares de arquitectura, revisión de código y escalabilidad cloud.'],
                ['MT', 'Miguel Torres',  'Head of Security', '10+ años', 'Dirige auditorías ofensivas, hardening, cumplimiento y respuesta ante incidentes.'],
                ['LS', 'Laura Sánchez',  'Lead Developer',   '8+ años',  'Especialista full-stack en interfaces de alto rendimiento y sistemas empresariales.'],
            ];
            foreach ($team as [$initials, $name, $role, $exp, $bio]):
            ?>
                <article data-reveal class="about-leader-card">
                    <div class="flex items-center gap-3.5">
                        <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#031538] text-[16px] font-bold text-[#b8d4ff]">
                            <?= e($initials) ?>
                        </div>
                        <div>
                            <h3 class="text-[19px] font-bold tracking-[-0.02em] text-[#010d23]"><?= e($name) ?></h3>
                            <p class="text-[13.5px] font-semibold text-[#004fdb]" style="font-variant-numeric: tabular-nums;"><?= e($role) ?> · <?= e($exp) ?></p>
                        </div>
                    </div>
                    <p class="mt-4 text-[14.5px] leading-[1.62] text-[#455973]"><?= e($bio) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php partial('regional-impact'); ?>
