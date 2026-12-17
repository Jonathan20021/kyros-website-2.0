<?php
$pageKey       = $meta['page_key']    ?? $view;
$ogImage       = $meta['og_image']    ?? url('assets/img/og-default.jpg');
$canonical     = $meta['canonical']   ?? url(current_path());
$title         = $meta['title']       ?? 'KYROS Solutions';
$description   = $meta['description'] ?? 'Soluciones tecnológicas, seguras e inteligentes para empresas modernas.';
$bodyClass     = trim(($meta['body_class'] ?? '') . ($pageKey === 'home' ? ' page-home' : ''));

?>
<!DOCTYPE html>
<html lang="es-DO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="dark light">
    <meta name="theme-color" content="#010d23">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="x-ua-compatible" content="IE=edge">

    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="author" content="KYROS Solutions">
    <meta name="publisher" content="KYROS Solutions">
    <meta name="application-name" content="KYROS Solutions">
    <meta name="apple-mobile-web-app-title" content="KYROS">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="rating" content="general">
    <meta name="distribution" content="global">
    <meta name="keywords" content="desarrollo de software, ciberseguridad, infraestructura de redes, soporte técnico 24/7, software a medida, SaaS, pentesting, helpdesk, KYROS Solutions, República Dominicana, Latinoamérica">

    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">

    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="es" href="<?= e(url(current_path())) ?>">
    <link rel="alternate" hreflang="es-DO" href="<?= e(url(current_path())) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e(url(current_path())) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="KYROS Solutions">
    <meta property="og:locale" content="es_DO">
    <meta property="og:locale:alternate" content="es_ES">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="KYROS Solutions · Ingeniería tecnológica para empresas modernas">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@kyrossolutions">
    <meta name="twitter:creator" content="@kyrossolutions">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:image:alt" content="KYROS Solutions">

    <!-- Geo -->
    <meta name="geo.region" content="DO">
    <meta name="geo.placename" content="Santo Domingo">
    <meta name="geo.position" content="18.4861;-69.9312">
    <meta name="ICBM" content="18.4861, -69.9312">

    <!-- Favicons -->
    <link rel="icon" href="<?= asset('img/favicon.ico') ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= asset('img/favicon-16.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('img/favicon-32.png') ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= asset('img/favicon-48.png') ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= asset('img/icon-192.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('img/apple-touch-icon.png') ?>">

    <!-- Typography: Geometric Neo-Grotesk (Plus Jakarta Sans) + Editorial Italic Serif (Cormorant Garamond 700i) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,600;1,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "<?= e(url('/#organization')) ?>",
          "name": "KYROS Solutions",
          "alternateName": ["KYROS", "Kyros RD"],
          "url": "<?= e(url('/')) ?>",
          "logo": {
            "@type": "ImageObject",
            "url": "<?= e(asset('img/logo.png')) ?>",
            "width": 399,
            "height": 123
          },
          "image": "<?= e($ogImage) ?>",
          "description": "Desarrollo de software a medida, ciberseguridad avanzada, soporte IT 24/7 e infraestructura de redes para empresas modernas en Latinoamérica.",
          "email": "info@kyrosrd.com",
          "telephone": "+<?= kyros_phone_digits() ?>",
          "foundingDate": "2016",
          "areaServed": [
            {"@type": "Place", "name": "Latin America"},
            {"@type": "Country", "name": "Dominican Republic"}
          ],
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Santo Domingo",
            "addressCountry": "DO"
          },
          "contactPoint": [
            {
              "@type": "ContactPoint",
              "telephone": "+<?= kyros_phone_digits() ?>",
              "email": "info@kyrosrd.com",
              "contactType": "customer service",
              "availableLanguage": ["Spanish", "English"],
              "areaServed": ["DO", "LATAM"]
            }
          ],
          "sameAs": [
            "https://www.linkedin.com/company/kyrossolutions",
            "https://www.instagram.com/kyrossolutions"
          ]
        },
        {
          "@type": "WebSite",
          "@id": "<?= e(url('/#website')) ?>",
          "url": "<?= e(url('/')) ?>",
          "name": "KYROS Solutions",
          "inLanguage": "es-DO",
          "publisher": {"@id": "<?= e(url('/#organization')) ?>"}
        },
        {
          "@type": "WebPage",
          "@id": "<?= e($canonical . '#webpage') ?>",
          "url": "<?= e($canonical) ?>",
          "name": <?= json_encode($title, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
          "description": <?= json_encode($description, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
          "inLanguage": "es-DO",
          "isPartOf": {"@id": "<?= e(url('/#website')) ?>"},
          "about": {"@id": "<?= e(url('/#organization')) ?>"}
        }
        <?php if ($pageKey === 'home' && !empty($homeFaqsList)): ?>,
        {
          "@type": "ProfessionalService",
          "@id": "<?= e(url('/#service')) ?>",
          "name": "KYROS Solutions",
          "url": "<?= e(url('/')) ?>",
          "image": "<?= e($ogImage) ?>",
          "telephone": "+<?= kyros_phone_digits() ?>",
          "email": "info@kyrosrd.com",
          "priceRange": "$$",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Santo Domingo",
            "addressCountry": "DO"
          },
          "openingHoursSpecification": [{
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
            "opens": "00:00",
            "closes": "23:59"
          }],
          "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Servicios tecnológicos",
            "itemListElement": [
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Desarrollo de software a medida", "url": "<?= e(url('/services/software-development')) ?>"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Ciberseguridad empresarial", "url": "<?= e(url('/services/cybersecurity')) ?>"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Soporte técnico 24/7", "url": "<?= e(url('/services/technical-support')) ?>"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Infraestructura de redes", "url": "<?= e(url('/services/network-infrastructure')) ?>"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Manejo de redes sociales", "url": "<?= e(url('/services/social-media')) ?>"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Páginas web para médicos y especialistas", "url": "<?= e(url('/services/medical-websites')) ?>"}}
            ]
          }
        },
        {
          "@type": "FAQPage",
          "@id": "<?= e(url('/#faq')) ?>",
          "mainEntity": [
            <?php foreach ($homeFaqsList as $i => [$q, $a]): ?>
            {
              "@type": "Question",
              "name": <?= json_encode($q, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
              "acceptedAnswer": {"@type": "Answer", "text": <?= json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>}
            }<?= $i < count($homeFaqsList) - 1 ? ',' : '' ?>
            <?php endforeach; ?>
          ]
        }
        <?php endif; ?>
      ]
    }
    </script>
</head>
<body class="<?= e($bodyClass) ?> bg-[#010d23] text-white min-h-screen flex flex-col antialiased">

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-full focus:bg-[#0056fb] focus:text-white">Saltar al contenido</a>

    <?php partial('header'); ?>

    <main id="main" class="flex-grow relative z-10">
        <?= $content ?>
    </main>

    <?php partial('footer'); ?>

    <!-- Floating quick-contact control -->
    <div class="float-bubble" data-bubble>
        <div id="quick-contact" class="float-bubble__panel" role="dialog" aria-label="Contacto rápido">
            <div class="flex items-center gap-3 px-3 pt-2 pb-3 border-b border-white/10">
                <span class="relative flex size-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#4ade80] opacity-75"></span>
                    <span class="relative inline-flex rounded-full size-2.5 bg-[#4ade80]"></span>
                </span>
                <div class="leading-tight">
                    <div class="font-semibold text-[14px] text-white">Contacta con KYROS</div>
                    <div class="text-[12px] text-white/60">Santo Domingo, República Dominicana</div>
                </div>
            </div>
            <a href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener" class="float-bubble__row mt-1">
                <span class="size-9 rounded-xl bg-white/10 text-[#7aa7ff] flex items-center justify-center shrink-0">
                    <?= icon('whatsapp', 'w-5 h-5') ?>
                </span>
                <div class="leading-tight">
                    <div class="font-semibold text-[14px]">WhatsApp directo</div>
                    <div class="text-[12px] text-white/60">+1 <?= KYROS_PHONE ?></div>
                </div>
            </a>
            <a href="tel:+<?= kyros_phone_digits() ?>" class="float-bubble__row">
                <span class="size-9 rounded-xl bg-white/10 text-[#7aa7ff] flex items-center justify-center shrink-0">
                    <?= icon('phone', 'w-4 h-4') ?>
                </span>
                <div class="leading-tight">
                    <div class="font-semibold text-[14px]">Llamar a KYROS</div>
                    <div class="text-[12px] text-white/70">+1 <?= KYROS_PHONE ?></div>
                </div>
            </a>
            <a href="mailto:info@kyrosrd.com" class="float-bubble__row">
                <span class="size-9 rounded-xl bg-white/10 text-[#7aa7ff] flex items-center justify-center shrink-0">
                    <?= icon('mail', 'w-4 h-4') ?>
                </span>
                <div class="leading-tight">
                    <div class="font-semibold text-[14px]">Correo corporativo</div>
                    <div class="text-[12px] text-white/60">info@kyrosrd.com</div>
                </div>
            </a>
            <a href="<?= url('/hablemos') ?>" class="float-bubble__row">
                <span class="size-9 rounded-xl bg-[#0056fb] text-white flex items-center justify-center shrink-0">
                    <?= icon('message', 'w-4 h-4') ?>
                </span>
                <div class="leading-tight">
                    <div class="font-semibold text-[14px]">Iniciar proyecto</div>
                    <div class="text-[12px] text-white/60">Propuesta formal en 48h</div>
                </div>
            </a>
        </div>
        <button type="button" class="float-bubble__main" aria-controls="quick-contact" aria-expanded="false" aria-label="Abrir contacto rápido" data-bubble-toggle>
            <svg class="w-5 h-5 transition-opacity duration-200" data-bubble-icon-open fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            <svg class="w-5 h-5 absolute opacity-0 transition-opacity duration-200" data-bubble-icon-close fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/></svg>
        </button>
    </div>

    <script>
        // ─── Floating bubble open/close & reveal ───
        (() => {
            const root = document.querySelector('[data-bubble]');
            if (!root) return;
            const btn = root.querySelector('[data-bubble-toggle]');
            const open = root.querySelector('[data-bubble-icon-open]');
            const close = root.querySelector('[data-bubble-icon-close]');
            const isHome = document.body.classList.contains('page-home');

            const setOpen = (v) => {
                root.classList.toggle('is-open', v);
                btn.setAttribute('aria-expanded', String(v));
                btn.setAttribute('aria-label', v ? 'Cerrar contacto rápido' : 'Abrir contacto rápido');
                if (open) open.style.opacity = v ? '0' : '1';
                if (close) close.style.opacity = v ? '1' : '0';
            };
            btn.addEventListener('click', () => {
                const expand = !root.classList.contains('is-open');
                setOpen(expand);
                if (expand) root.querySelector('a').focus({ preventScroll: true });
            });
            document.addEventListener('click', e => { if (!root.contains(e.target)) setOpen(false); });
            document.addEventListener('focusin', e => { if (!root.contains(e.target)) setOpen(false); });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && root.classList.contains('is-open')) {
                    setOpen(false);
                    btn.focus({ preventScroll: true });
                }
            });

            // Keep the fixed contact button clear of mobile controls.
            const overlaps = new Set();
            const refresh = () => {
                const show = (!isHome || scrollY > 360) && (!overlaps.size || root.matches(':focus-within'));
                if (!show && root.classList.contains('is-open')) setOpen(false);
                if (root.inert !== !show) root.inert = !show;
                const opacity = show ? '1' : '0';
                if (root.style.opacity !== opacity) root.style.opacity = opacity;
            };
            let observer;
            const measure = () => {
                observer?.disconnect();
                overlaps.clear();
                if (innerWidth <= 960 && 'IntersectionObserver' in window) {
                    const area = btn.getBoundingClientRect();
                    observer = new IntersectionObserver(entries => {
                        for (const entry of entries) {
                            if (entry.isIntersecting) overlaps.add(entry.target);
                            else overlaps.delete(entry.target);
                        }
                        refresh();
                    }, { rootMargin: '-' + Math.floor(area.top - 8) + 'px 0px 0px -' + Math.floor(area.left - 8) + 'px' });
                    document.querySelectorAll('main summary, main button, main input, main select, main textarea, .case-item, main .btn-fx, .chat-link').forEach(el => observer.observe(el));
                }
                refresh();
            };
            measure();
            window.addEventListener('resize', measure, { passive: true });
            if (isHome) window.addEventListener('scroll', refresh, { passive: true });
        })();
    </script>

    <script src="<?= asset('js/kyros-ultra.js') ?>" defer></script>
    <?php if (current_path() === '/'): ?>
        <script src="<?= asset('js/kyros-orbit.js') ?>" defer></script>
        <script src="<?= asset('js/kyros-products.js') ?>" defer></script>
    <?php endif; ?>
    <?php if (current_path() === '/hablemos'): ?>
        <script src="<?= asset('js/kyros-brief.js') ?>" defer></script>
    <?php endif; ?>
    <?php if (current_path() === '/mi-pagina-medica'): ?>
        <script src="<?= asset('js/kyros-medical-form.js') ?>" defer></script>
    <?php endif; ?>
</body>
</html>
