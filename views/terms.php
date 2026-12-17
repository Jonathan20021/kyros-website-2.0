<?php require_once base_path('views/partials/icons.php'); ?>

<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>
    <div class="relative z-10 legal-hero-inner">
        <a href="<?= url('/') ?>" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.05] px-4 py-1.5 text-[13px] font-medium text-[#d7e5ff] transition-colors hover:bg-white/10 hover:text-white">
            <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
            <span>Volver al inicio</span>
        </a>
        <h1 class="mt-6 text-[clamp(32px,4.6vw,54px)] font-semibold leading-[1.1] tracking-[-0.03em] text-white">
            Términos y <span class="text-display-accent text-[#8cb8ff]">Condiciones</span>
        </h1>
        <p class="mt-2.5 text-[13.5px] text-[#b9cde9]" style="font-variant-numeric: tabular-nums;">Última actualización: <?= date('d/m/Y') ?></p>
    </div>
</section>

<section data-nav-theme="light" class="ky-surface-light">
    <div class="legal-layout">
        <nav class="legal-toc" aria-label="Contenido de la página">
            <p class="legal-toc__title">En esta página</p>
            <ol>
                <li><a href="#uso-del-sitio"><span class="tabular-nums">01</span>Uso del sitio</a></li>
                <li><a href="#propiedad-intelectual"><span class="tabular-nums">02</span>Propiedad intelectual</a></li>
                <li><a href="#servicios"><span class="tabular-nums">03</span>Servicios</a></li>
                <li><a href="#limitacion-de-responsabilidad"><span class="tabular-nums">04</span>Limitación de responsabilidad</a></li>
                <li><a href="#ley-aplicable"><span class="tabular-nums">05</span>Ley aplicable</a></li>
                <li><a href="#contacto"><span class="tabular-nums">06</span>Contacto</a></li>
            </ol>
        </nav>
        <div class="prose-kyros legal-prose">
            <p>Bienvenido a kyrosrd.com. Al acceder y utilizar este sitio web aceptas los siguientes términos y condiciones.</p>
            <h2 id="uso-del-sitio">1. Uso del sitio</h2>
            <p>Este sitio se proporciona con fines informativos sobre los servicios ofrecidos por <strong>KYROS Solutions</strong>. No se permite realizar actividades ilegales, intentar comprometer la seguridad o disponibilidad del sitio ni recopilar datos sin consentimiento.</p>
            <h2 id="propiedad-intelectual">2. Propiedad intelectual</h2>
            <p>Todo el contenido del sitio (textos, gráficos, logos, código) es propiedad de KYROS Solutions o de sus licenciantes y está protegido por las leyes de propiedad intelectual.</p>
            <h2 id="servicios">3. Servicios</h2>
            <p>La contratación de servicios se rige por contratos específicos firmados entre las partes, donde se establecen alcances, plazos, precios y acuerdos SLA.</p>
            <h2 id="limitacion-de-responsabilidad">4. Limitación de responsabilidad</h2>
            <p>KYROS Solutions no se hace responsable por daños indirectos, incidentales o consecuentes derivados del uso informativo de este sitio.</p>
            <h2 id="ley-aplicable">5. Ley aplicable</h2>
            <p>Estos términos se rigen por las leyes de la República Dominicana. Cualquier controversia se someterá a los tribunales competentes de Santo Domingo.</p>
            <h2 id="contacto">6. Contacto</h2>
            <p><a href="mailto:info@kyrosrd.com">info@kyrosrd.com</a> · <a href="tel:+<?= kyros_phone_digits() ?>">+1 <?= KYROS_PHONE ?></a>.</p>
        </div>
    </div>
</section>
