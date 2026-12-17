<?php require_once base_path('views/partials/icons.php'); ?>

<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>
    <div class="relative z-10 legal-hero-inner">
        <a href="<?= url('/') ?>" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.05] px-4 py-1.5 text-[13px] font-medium text-[#d7e5ff] transition-colors hover:bg-white/10 hover:text-white">
            <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
            <span>Volver al inicio</span>
        </a>
        <h1 class="mt-6 text-[clamp(32px,4.6vw,54px)] font-semibold leading-[1.1] tracking-[-0.03em] text-white">
            Política de <span class="text-display-accent text-[#8cb8ff]">Privacidad</span>
        </h1>
        <p class="mt-2.5 text-[13.5px] text-[#b9cde9]" style="font-variant-numeric: tabular-nums;">Última actualización: <?= date('d/m/Y') ?></p>
    </div>
</section>

<section data-nav-theme="light" class="ky-surface-light">
    <div class="legal-layout">
        <nav class="legal-toc" aria-label="Contenido de la página">
            <p class="legal-toc__title">En esta página</p>
            <ol>
                <li><a href="#informacion-que-recopilamos"><span class="tabular-nums">01</span>Información que recopilamos</a></li>
                <li><a href="#como-usamos-tu-informacion"><span class="tabular-nums">02</span>Cómo usamos tu información</a></li>
                <li><a href="#conservacion-de-datos"><span class="tabular-nums">03</span>Conservación de datos</a></li>
                <li><a href="#tus-derechos"><span class="tabular-nums">04</span>Tus derechos</a></li>
                <li><a href="#seguridad"><span class="tabular-nums">05</span>Seguridad</a></li>
                <li><a href="#contacto"><span class="tabular-nums">06</span>Contacto</a></li>
            </ol>
        </nav>
        <div class="prose-kyros legal-prose">
            <p>En <strong>KYROS Solutions</strong> respetamos tu privacidad. Esta política explica qué información recopilamos cuando interactúas con kyrosrd.com y cómo la utilizamos.</p>
            <h2 id="informacion-que-recopilamos">1. Información que recopilamos</h2>
            <ul>
                <li><strong>Información de contacto:</strong> nombre, email, empresa y teléfono que nos proporcionas voluntariamente al completar nuestros formularios.</li>
                <li><strong>Datos técnicos:</strong> dirección IP, tipo de navegador, sistema operativo y páginas visitadas con fines de seguridad y analítica.</li>
                <li><strong>Cookies:</strong> cookies estrictamente necesarias para el funcionamiento del sitio y prevención de spam.</li>
            </ul>
            <h2 id="como-usamos-tu-informacion">2. Cómo usamos tu información</h2>
            <ul>
                <li>Para responder tus consultas y entregar los servicios solicitados.</li>
                <li>Para mejorar nuestro sitio web y operaciones técnicas.</li>
                <li>Para cumplir obligaciones legales y proteger nuestros derechos.</li>
            </ul>
            <p><strong>No vendemos ni compartimos</strong> tu información personal con terceros para fines de marketing.</p>
            <h2 id="conservacion-de-datos">3. Conservación de datos</h2>
            <p>Conservamos tus datos solo durante el tiempo necesario para los fines descritos o según lo exija la ley. Puedes solicitar eliminación escribiendo a <a href="mailto:info@kyrosrd.com">info@kyrosrd.com</a>.</p>
            <h2 id="tus-derechos">4. Tus derechos</h2>
            <p>Tienes derecho a acceder, rectificar, eliminar u oponerte al tratamiento de tus datos personales.</p>
            <h2 id="seguridad">5. Seguridad</h2>
            <p>Implementamos medidas técnicas y organizativas rigurosas: cifrado en tránsito (HTTPS), control de accesos, auditorías periódicas y buenas prácticas de seguridad.</p>
            <h2 id="contacto">6. Contacto</h2>
            <p>Escríbenos a <a href="mailto:info@kyrosrd.com">info@kyrosrd.com</a> o llámanos al <a href="tel:+<?= kyros_phone_digits() ?>">+1 <?= KYROS_PHONE ?></a>.</p>
        </div>
    </div>
</section>
