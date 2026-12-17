<?php
require_once base_path('views/partials/icons.php');

$serviceMenu = [
    [
        'title' => 'Desarrollo de Software',
        'sub'   => 'SaaS, ERPs, portales y APIs a medida',
        'href'  => '/services/software-development',
        'bg'    => 'bg-[#b8d0ff]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'code',
    ],
    [
        'title' => 'Ciberseguridad',
        'sub'   => 'Pentesting, auditorías OWASP e ISO 27001',
        'href'  => '/services/cybersecurity',
        'bg'    => 'bg-[#fbebca]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'shield',
    ],
    [
        'title' => 'Soporte Técnico 24/7',
        'sub'   => 'Mesa de ayuda y monitoreo bajo SLA',
        'href'  => '/services/technical-support',
        'bg'    => 'bg-[#cef8e4]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'headset',
    ],
    [
        'title' => 'Infraestructura de Redes',
        'sub'   => 'Cableado certificado, Wi-Fi 6 y firewalls',
        'href'  => '/services/network-infrastructure',
        'bg'    => 'bg-[#b8d0ff]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'network',
    ],
    [
        'title' => 'Webs para Médicos',
        'sub'   => 'Consultorios digitales con citas online',
        'href'  => '/services/medical-websites',
        'bg'    => 'bg-[#fbebca]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'stethoscope',
    ],
    [
        'title' => 'Redes Sociales B2B',
        'sub'   => 'Posicionamiento digital y contenido',
        'href'  => '/services/social-media',
        'bg'    => 'bg-[#cef8e4]',
        'ink'   => 'text-[#010d23]',
        'icon'  => 'megaphone',
    ],
];
?>
<!-- DESKTOP MORPHING HEADER (Techwitpro Bar -> Floating Glass Pill Capsule) -->
<header
    id="site-header"
    data-nav-hidden="false"
    data-nav-mode="bar"
    data-nav-tone="dark"
    data-default-tone="dark"
    class="site-header fixed inset-x-0 top-0 z-50 h-[90px] will-change-transform max-lg:hidden bg-transparent shadow-none"
    style="--pill-w: 756px;"
>
    <div class="site-nav-shell flex items-center justify-between">
        <!-- Two-part official KYROS logo: full white lockup in bar mode -> pure hexagonal K emblem in pill mode -->
        <a href="<?= url('/') ?>" class="site-nav-logo intro relative flex h-[38px] w-[124px] shrink-0 items-center" style="--intro-delay:60ms;--intro-y:-14px;" aria-label="KYROS Solutions">
            <span class="relative block h-[38px] w-[35px] shrink-0 overflow-hidden">
                <img src="<?= asset('img/logo.png') ?>" alt="" width="123" height="38" decoding="async" class="h-[38px] w-[123px] max-w-none select-none brightness-0 invert">
            </span>
            <span class="site-nav-wordmark relative block h-[38px] w-[88px] shrink-0 overflow-hidden">
                <img src="<?= asset('img/logo.png') ?>" alt="KYROS Solutions" width="123" height="38" decoding="async" class="h-[38px] w-[123px] max-w-none -translate-x-[35px] select-none brightness-0 invert">
            </span>
        </a>

        <!-- Center Navigation Links + Interactive Servicios Mega-Dropdown -->
        <nav class="hidden shrink-0 items-center gap-6 lg:flex" aria-label="Navegación principal">
            <a href="<?= url('/') ?>" <?= is_active('/') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/') ?>" style="--intro-delay:140ms;--intro-y:-14px;">
                Inicio
            </a>

            <div class="nav-mega-wrap intro" data-mega-wrap style="--intro-delay:200ms;--intro-y:-14px;">
                <button
                    type="button"
                    data-mega-toggle
                    aria-expanded="false"
                    <?= is_active('/services') ? 'aria-current="true"' : '' ?>
                    class="flex items-center gap-[6px] text-[16.5px] font-medium transition-colors duration-300 <?= is_active('/services') ? 'text-white' : 'text-white/80 hover:text-white' ?>"
                >
                    <span>Servicios</span>
                    <img data-mega-chevron src="<?= asset('img/tw/down.svg') ?>" alt="" width="12" height="6" decoding="async" class="h-1.5 w-3 transition-transform duration-300">
                </button>

                <!-- Floating Dark-Glass Mega Panel (Exact Techwitpro Mega Menu) -->
                <div class="nav-mega-panel" role="group" aria-label="Servicios de KYROS">
                    <div class="rounded-[20px] bg-white/[0.04] p-3.5">
                        <div class="flex items-center justify-between px-1.5 pb-2.5">
                            <p class="text-[12px] font-medium uppercase tracking-[0.14em] text-white/45">Qué construimos</p>
                            <a href="<?= url('/services') ?>" class="text-[12.5px] font-medium text-[#8cb8ff] hover:text-white transition-colors">Ver los 6 servicios →</a>
                        </div>
                        <ul class="grid grid-cols-2 gap-1.5">
                            <?php foreach ($serviceMenu as $item): ?>
                                <li>
                                    <a href="<?= url($item['href']) ?>" class="flex items-center gap-3 rounded-[14px] p-2.5 transition-colors hover:bg-white/[0.08]">
                                        <span class="grid size-8 shrink-0 place-items-center rounded-lg <?= $item['bg'] ?> <?= $item['ink'] ?>">
                                            <?= icon($item['icon'], 'size-4') ?>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-[14px] font-semibold leading-snug text-white"><?= e($item['title']) ?></span>
                                            <span class="block truncate text-[12px] text-white/55"><?= e($item['sub']) ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Electric Blue Consultation Card inside Dropdown -->
                    <div class="relative mt-2.5 overflow-hidden rounded-[20px] bg-[#0056fb] p-4 text-white">
                        <span aria-hidden="true" class="pointer-events-none absolute -right-10 -top-12 size-36 rounded-full bg-white/10"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute -bottom-16 right-10 size-28 rounded-full bg-white/[0.07]"></span>
                        <div class="relative flex items-center justify-between gap-4">
                            <div>
                                <p class="text-[17px] font-semibold leading-snug tracking-[-0.01em]">¿Tienes un proyecto en mente?</p>
                                <p class="mt-0.5 text-[13px] text-white/80">Llamada de 30 minutos gratis, sin compromisos.</p>
                            </div>
                            <a href="<?= url('/hablemos') ?>" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-full bg-white px-4 text-[13.5px] font-semibold text-[#010d23] shadow-sm transition-transform hover:-translate-y-0.5 active:scale-[0.97]">
                                <span>Agendar Llamada</span>
                                <img src="<?= asset('img/tw/arrow-up-right-dark.svg') ?>" alt="" width="14" height="14" class="size-3.5">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= url('/proyectos') ?>" <?= is_active('/proyectos') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/proyectos') ?>" style="--intro-delay:260ms;--intro-y:-14px;">
                Proyectos
            </a>
            <a href="<?= url('/productos') ?>" <?= is_active('/productos') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/productos') ?>" style="--intro-delay:290ms;--intro-y:-14px;">
                Productos
            </a>
            <a href="<?= url('/about') ?>" <?= is_active('/about') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/about') ?>" style="--intro-delay:320ms;--intro-y:-14px;">
                Nosotros
            </a>
            <a href="<?= url('/blog') ?>" <?= is_active('/blog') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/blog') ?>" style="--intro-delay:380ms;--intro-y:-14px;">
                Blog
            </a>
            <a href="<?= url('/contact') ?>" <?= is_active('/contact') ? 'aria-current="page"' : '' ?> class="intro text-[16.5px] font-medium transition-colors duration-300 <?= nav_link_class('/contact') ?>" style="--intro-delay:440ms;--intro-y:-14px;">
                Contacto
            </a>
        </nav>

        <!-- Right White Pill CTA with 3D Rolling Characters -->
        <div class="intro shrink-0" style="--intro-delay:500ms;--intro-y:-14px;">
            <?= tw_btn('Hablemos', url('/hablemos'), 'white', 'arrow', 'h-[42px] text-[16px] gap-2.5 pl-[20px] pr-[4px]') ?>
        </div>
    </div>
</header>

<!-- MOBILE FLOATING GLASS PILL BAR (<1024px) -->
<div class="fixed inset-x-0 top-3 z-50 px-3.5 lg:hidden">
    <div class="mobile-pill-bar mx-auto flex h-[58px] max-w-[560px] items-center justify-between rounded-full pl-4 pr-2">
        <a href="<?= url('/') ?>" class="flex items-center" aria-label="KYROS Solutions">
            <img src="<?= asset('img/logo.png') ?>" alt="KYROS Solutions" width="110" height="34" class="h-[31px] w-auto brightness-0 invert">
        </a>
        <div class="flex items-center gap-2">
            <a href="<?= url('/hablemos') ?>" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white px-3.5 text-[13.5px] font-semibold text-[#010d23]">
                <span>Hablemos</span>
                <img src="<?= asset('img/tw/arrow-up-right-dark.svg') ?>" alt="" width="13" height="13" class="size-3.5">
            </a>
            <button
                id="nav-toggle"
                type="button"
                aria-expanded="false"
                aria-label="Abrir menú"
                class="grid size-10 place-items-center rounded-full bg-white/10 text-white transition-colors active:bg-white/20"
            >
                <svg id="nav-icon-open" class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="4" y1="8" x2="20" y2="8" stroke-linecap="round"/><line x1="4" y1="16" x2="20" y2="16" stroke-linecap="round"/></svg>
                <svg id="nav-icon-close" class="size-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</div>

<!-- MOBILE FULLSCREEN DARK-GLASS DRAWER -->
<div id="mobile-sheet" class="mobile-drawer fixed inset-0 z-40 overflow-y-auto bg-[#010d23]/95 pt-24 pb-10 px-4 backdrop-blur-2xl lg:hidden" aria-hidden="true">
    <div class="mx-auto max-w-[540px] space-y-3">
        <nav class="rounded-[22px] bg-white/[0.04] p-3 border border-white/10" aria-label="Menú móvil">
            <?php
            $mobilePrimary = [
                ['/', 'Inicio'],
                ['/services', 'Servicios'],
                ['/proyectos', 'Proyectos'],
                ['/productos', 'Productos'],
                ['/about', 'Nosotros'],
                ['/blog', 'Blog'],
                ['/contact', 'Contacto'],
            ];
            foreach ($mobilePrimary as [$p, $lbl]):
                $act = is_active($p);
            ?>
                <a href="<?= url($p) ?>" class="flex items-center justify-between rounded-[14px] px-3.5 py-3 text-[18px] font-semibold transition-colors <?= $act ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/5 hover:text-white' ?>">
                    <span><?= e($lbl) ?></span>
                    <svg class="size-4 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Mobile Services Grid (Exact BLOCK 10) -->
        <section class="rounded-[22px] bg-white/[0.04] p-3.5 border border-white/10">
            <p class="px-1 pb-2.5 text-[12px] font-medium uppercase tracking-[0.14em] text-white/45">Qué construimos</p>
            <ul class="grid grid-cols-2 gap-1.5">
                <?php foreach ($serviceMenu as $item): ?>
                    <li>
                        <a href="<?= url($item['href']) ?>" class="flex min-h-[46px] items-center gap-2.5 rounded-[14px] px-2.5 py-1.5 text-[13.5px] leading-tight text-white/80 transition-colors active:bg-white/10">
                            <span class="grid size-7 shrink-0 place-items-center rounded-lg <?= $item['bg'] ?> <?= $item['ink'] ?>">
                                <?= icon($item['icon'], 'size-4') ?>
                            </span>
                            <span><?= e($item['title']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Mobile Blue CTA Card (Exact BLOCK 11) -->
        <section class="relative overflow-hidden rounded-[22px] bg-[#0056fb] p-4 text-white">
            <span aria-hidden="true" class="pointer-events-none absolute -right-10 -top-12 size-36 rounded-full bg-white/10"></span>
            <span aria-hidden="true" class="pointer-events-none absolute -bottom-16 right-10 size-28 rounded-full bg-white/[0.07]"></span>
            <p class="relative text-[18px] font-semibold leading-snug tracking-[-0.01em]">¿Tienes un proyecto en mente?</p>
            <p class="relative mt-0.5 text-[13.5px] text-white/75">Llamada de 30 minutos gratis, sin compromisos.</p>
            <div class="relative mt-3.5 flex items-center justify-between gap-3">
                <a href="<?= url('/hablemos') ?>" class="inline-flex h-10 items-center gap-2 rounded-full bg-white px-4 text-[14px] font-semibold text-[#010d23]">
                    <span>Agendar Sesión</span>
                    <img src="<?= asset('img/tw/arrow-up-right-dark.svg') ?>" alt="" width="14" height="14" class="size-3.5">
                </a>
                <a href="mailto:info@kyrosrd.com" class="truncate text-[13px] font-medium text-white/85 underline-offset-4 active:underline">info@kyrosrd.com</a>
            </div>
        </section>
    </div>
</div>
