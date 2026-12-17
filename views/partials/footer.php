<?php
// En las páginas que ya son un formulario de contacto, la llamada a la acción
// del pie sobra: solo queda la marca, y el fondo sube para que el resplandor
// siga detrás del logo.
$footerCta = !in_array(current_path(), ['/contact', '/hablemos', '/mi-pagina-medica', '/productos'], true);
?>
<footer data-nav-theme="dark" class="relative overflow-hidden bg-[#010d23] px-4 pb-28 pt-16 text-white md:px-6 md:pt-[100px] lg:pb-12 lg:px-[100px]">
    <!-- Exact Techwitpro Footer Atmospheric SVG -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0">
        <img src="<?= asset('img/tw/footer-bg.svg') ?>" alt="" class="absolute inset-x-0 bottom-0 w-full object-cover object-top opacity-90 <?= $footerCta ? 'top-0 h-full' : '-top-[220px] h-[calc(100%+220px)] md:-top-[260px] md:h-[calc(100%+260px)]' ?>" draggable="false" loading="lazy" decoding="async">
    </div>

    <div class="relative z-10 mx-auto flex max-w-[1240px] flex-col gap-12 md:gap-[60px]">

        <!-- Contacto y marca oficial -->
        <div class="flex flex-col items-center gap-10 md:gap-12">
            <?php if ($footerCta): ?>
            <div class="flex max-w-[980px] flex-col items-center gap-8 text-center md:gap-10">
                <h2 class="text-balance">
                    <span class="block text-[clamp(24px,3.5vw,43px)] font-medium leading-[1.3] tracking-[-0.02em]">
                        ¿Tienes un proyecto en mente?
                    </span>
                    <span class="text-display-accent mt-1 block text-[clamp(28px,4vw,48px)] leading-[1.1] tracking-[-0.04em]">
                        Hablemos.
                    </span>
                </h2>

                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-[15px]">
                    <?= tw_btn('Iniciar proyecto', url('/hablemos'), 'blue', 'phone') ?>
                    <?= tw_btn('Contáctanos', url('/contact'), 'white', 'arrow') ?>
                </div>
            </div>
            <?php endif; ?>

            <a class="footer-brand" href="<?= url('/') ?>" aria-label="KYROS Solutions · Inicio">
                <img src="<?= asset('img/logo.png') ?>" width="399" height="123" alt="KYROS Solutions" loading="lazy" decoding="async">
            </a>
        </div>

        <!-- 4-Column Regional Hubs Row with Circular Flag Emblems (Exact BLOCK 9 middle row) -->
        <div class="grid grid-cols-1 gap-8 border-y border-white/15 py-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0">
            <div class="flex flex-row items-center gap-4 sm:flex-col sm:items-start sm:gap-4 lg:pr-8 lg:border-r lg:border-white/20">
                <!-- Dominican Republic Flag SVG -->
                <span class="grid size-10 shrink-0 overflow-hidden rounded-full ring-1 ring-white/20">
                    <svg viewBox="0 0 40 40" class="size-full"><rect width="17" height="17" fill="#002d62"/><rect x="23" width="17" height="17" fill="#ce1126"/><rect y="23" width="17" height="17" fill="#ce1126"/><rect x="23" y="23" width="17" height="17" fill="#002d62"/><rect x="17" width="6" height="40" fill="#ffffff"/><rect y="17" width="40" height="6" fill="#ffffff"/></svg>
                </span>
                <div>
                    <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[20px]">Sede principal</p>
                    <p class="text-[13.5px] text-white/55">Santo Domingo, RD</p>
                </div>
            </div>

            <div class="flex flex-row items-center gap-4 sm:flex-col sm:items-start sm:gap-4 lg:px-8 lg:border-r lg:border-white/20">
                <img src="<?= asset('img/tw/flag-us.svg') ?>" alt="" class="size-10 shrink-0 rounded-full object-cover ring-1 ring-white/20">
                <div>
                    <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[20px]">Estados Unidos</p>
                    <p class="text-[13.5px] text-white/55">Soporte bilingüe</p>
                </div>
            </div>

            <div class="flex flex-row items-center gap-4 sm:flex-col sm:items-start sm:gap-4 lg:px-8 lg:border-r lg:border-white/20">
                <img src="<?= asset('img/tw/flag-ca.svg') ?>" alt="" class="size-10 shrink-0 rounded-full object-cover ring-1 ring-white/20">
                <div>
                    <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[20px]">Canadá</p>
                    <p class="text-[13.5px] text-white/55">Infraestructura y nube</p>
                </div>
            </div>

            <div class="flex flex-row items-center gap-4 sm:flex-col sm:items-start sm:gap-4 lg:pl-8">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#0056fb]/25 text-[#8cb8ff] ring-1 ring-white/20">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </span>
                <div>
                    <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[20px]">Latinoamérica</p>
                    <p class="text-[13.5px] text-white/55">Atención remota 24/7</p>
                </div>
            </div>
        </div>

        <!-- 4 Link Columns (Exact BLOCK 9 structure including yellow #ffb619 tag & social icons) -->
        <div class="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4 lg:gap-[80px]">
            <div class="flex flex-col gap-5">
                <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[22px]">Enlaces rápidos</p>
                <ul class="flex flex-col gap-4">
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/') ?>">Inicio</a></li>
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/about') ?>">Nosotros</a></li>
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/proyectos') ?>">Casos de estudio</a></li>
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/productos') ?>">Productos KYROS</a></li>
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/blog') ?>">Blog técnico</a></li>
                    <li><a href="<?= url('/hablemos') ?>" class="text-white/75 hover:text-white">Iniciar proyecto</a></li>
                    <li><a class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/contact') ?>">Contacto</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-5">
                <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[22px]">Servicios</p>
                <ul class="flex flex-col gap-4">
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/software-development') ?>">Desarrollo de Software</a></li>
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/cybersecurity') ?>">Ciberseguridad</a></li>
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/technical-support') ?>">Soporte Técnico 24/7</a></li>
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/network-infrastructure') ?>">Infraestructura de Redes</a></li>
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/medical-websites') ?>">Webs para Médicos</a></li>
                    <li><a class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white" href="<?= url('/services/social-media') ?>">Redes Sociales</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-5">
                <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[22px]">Contacto y legal</p>
                <ul class="flex flex-col gap-4">
                    <li><a href="tel:+<?= kyros_phone_digits() ?>" class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white">+1 <?= KYROS_PHONE ?></a></li>
                    <li><a href="mailto:info@kyrosrd.com" class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white">info@kyrosrd.com</a></li>
                    <li><a href="<?= url('/mi-pagina-medica') ?>" class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white">Portal Médico</a></li>
                    <li><a href="<?= url('/privacy') ?>" class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white">Privacidad</a></li>
                    <li><a href="<?= url('/terms') ?>" class="text-[15px] text-white/70 transition md:text-[17px] hover:text-white">Términos</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-5">
                <p class="text-[18px] font-bold tracking-[-0.01em] md:text-[22px]">Encuéntranos</p>
                <ul class="flex flex-col gap-4">
                    <li>
                        <a href="https://www.linkedin.com/company/kyrossolutions" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white">
                            <img src="<?= asset('img/tw/icon-linkedin.svg') ?>" alt="" class="size-6">LinkedIn
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/kyrossolutions" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white">
                            <img src="<?= asset('img/tw/icon-instagram.svg') ?>" alt="" class="size-6">Instagram
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-[15px] text-white/70 transition md:text-[17px] hover:text-white">
                            <?= icon('whatsapp', 'size-6') ?>WhatsApp
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar with Deck CTA (Exact BLOCK 9 bottom) -->
        <div class="flex flex-col gap-6 border-t border-white/15 pt-8 md:flex-row md:items-center md:justify-between">
            <p class="text-[14px] font-light opacity-70">© 2016–<?= date('Y') ?> KYROS Solutions. Todos los derechos reservados.</p>
            <a href="<?= url('/hablemos') ?>" class="inline-flex items-center gap-2.5 text-[17px] font-bold transition hover:opacity-80">
                <span class="grid size-10 place-items-center rounded-full bg-white text-[#010d23]"><?= icon('arrow-up-right','size-5') ?></span>
                <span>Solicitar una propuesta</span>
            </a>
        </div>

    </div>
</footer>
