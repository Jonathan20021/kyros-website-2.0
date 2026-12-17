<?php
require_once base_path('views/partials/icons.php');

$status     = flash('contact_status');
$generalErr = flash('contact_error');
$errors     = flash('contact_errors') ?: [];

$err = fn(string $f): string => $errors[$f] ?? '';

$serviceOptions = [
    'Desarrollo de Software',
    'Ciberseguridad',
    'Soporte & Helpdesk',
    'Infraestructura de Redes',
    'Redes Sociales',
    'Páginas Web para Médicos',
    'Consultoría / Otro',
];

$queryService = trim((string) ($_GET['service'] ?? ''));
if (!in_array($queryService, $serviceOptions, true)) {
    $queryService = '';
}
$selectedService = (string) old('service', $queryService);
?>

<?php if ($status === 'success'): ?>
<!-- ════════════════════════════════════════════════════════════
     SUCCESS — replaces the form entirely
     ════════════════════════════════════════════════════════════ -->
<section id="form" data-nav-theme="dark" class="project-confirmation tw-page-hero min-h-[78vh] flex items-center">
    <?php partial('page-hero-bg'); ?>
    <div class="relative z-10 max-w-[760px] mx-auto px-5 sm:px-8 text-center">
        <span class="brief-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6L9 17l-5-5" class="brief-check__path"/>
            </svg>
        </span>
        <h1 class="text-balance mt-8 text-[clamp(32px,4.8vw,58px)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
            Mensaje recibido.<br>
            <span class="text-display-accent text-[#8cb8ff]">Te respondemos muy pronto.</span>
        </h1>
        <p class="mt-5 text-[16px] leading-[1.65] max-w-[540px] mx-auto text-[#d3d5dd]">
            Un ingeniero senior de nuestro equipo revisará tu mensaje y te responderá en <strong class="text-white">menos de 24 horas hábiles</strong> con próximos pasos concretos.
        </p>
        <p class="mt-4 text-[14px] text-[#bfd3f5]">
            ¿Necesitas atención inmediata? Escríbenos por WhatsApp al
            <a href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-white underline underline-offset-4 hover:text-[#9ec5ff]">+1 <?= KYROS_PHONE ?></a>.
        </p>
        <div class="mt-10 flex flex-wrap gap-4 justify-center">
            <?= tw_btn('Ver Nuestro Trabajo', url('/proyectos'), 'blue', 'arrow') ?>
            <?= tw_btn('Volver Al Inicio', url('/'), 'white', 'arrow') ?>
        </div>
    </div>
</section>

<?php else: ?>
<!-- CONTACT MIDNIGHT HERO -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="intro tw-badge-dark" style="--intro-delay:80ms;">
            <span class="size-2 rounded-full bg-[#4ade80]"></span>
            <span>Respuesta en menos de 24 horas hábiles</span>
        </span>
        <h1 class="intro mx-auto mt-5 max-w-[820px] text-balance text-white" style="--intro-delay:160ms;">
            <span class="block text-[clamp(34px,5vw,62px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                Hablemos de tu próximo
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(40px,5.6vw,70px)] leading-[1.05] text-[#8cb8ff]">
                proyecto tecnológico
            </span>
        </h1>
        <p class="intro mx-auto mt-4 max-w-[600px] text-[16px] leading-[1.6] text-[#d3d5dd]" style="--intro-delay:240ms;">
            Cuéntanos tus objetivos o retos actuales. Un ingeniero senior revisará tu caso y te responderá con próximos pasos concretos.
        </p>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     CONTACT FORM + DIRECT CHANNELS RAIL
     ════════════════════════════════════════════════════════════ -->
<section id="form" data-nav-theme="light" class="project-brief contact-brief">
    <div class="brief-shell">

        <!-- ── Form column (first in DOM so mobile starts immediately at the fields) ── -->
        <div class="brief-main">

            <?php if ($generalErr): ?>
                <div class="brief-alert mb-6" role="alert">
                    <?= icon('x', 'w-4 h-4') ?>
                    <span><?= e((string) $generalErr) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="brief-alert mb-6" role="alert">
                    <?= icon('x', 'w-4 h-4') ?>
                    <span>Revisa los campos marcados: falta información por completar.</span>
                </div>
            <?php endif; ?>

            <form id="contact-form" action="<?= url('/contact') ?>" method="POST" novalidate>
                <?= csrf_field() ?>
                <div class="hp-field" aria-hidden="true">
                    <label for="website">Tu sitio web</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="contact-head">
                    <h2 class="brief-step__title">Envíanos un mensaje</h2>
                    <p class="brief-step__hint">
                        Completa el formulario o escríbenos directo por
                        <a href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener noreferrer" class="contact-inline-link">WhatsApp al +1 <?= KYROS_PHONE ?></a>.
                    </p>
                </div>

                <div class="brief-grid-2">
                    <div class="brief-field">
                        <label class="brief-label" for="name">Nombre completo <span class="req">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="120" autocomplete="name"
                               value="<?= e((string) old('name')) ?>"
                               class="brief-input <?= $err('name') ? 'is-invalid' : '' ?>"
                               placeholder="Juan Pérez" data-contact-required>
                        <?php if ($e = $err('name')): ?>
                            <p class="brief-err"><?= e($e) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="brief-field">
                        <label class="brief-label" for="email">Correo corporativo <span class="req">*</span></label>
                        <input id="email" name="email" type="email" required maxlength="160" autocomplete="email"
                               value="<?= e((string) old('email')) ?>"
                               class="brief-input <?= $err('email') ? 'is-invalid' : '' ?>"
                               placeholder="juan@empresa.com" data-contact-required>
                        <?php if ($e = $err('email')): ?>
                            <p class="brief-err"><?= e($e) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="brief-field">
                        <label class="brief-label" for="company">Empresa <span class="brief-optional">Opcional</span></label>
                        <input id="company" name="company" type="text" maxlength="160" autocomplete="organization"
                               value="<?= e((string) old('company')) ?>"
                               class="brief-input <?= $err('company') ? 'is-invalid' : '' ?>"
                               placeholder="Tu Empresa S.R.L.">
                        <?php if ($e = $err('company')): ?>
                            <p class="brief-err"><?= e($e) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="brief-field">
                        <label class="brief-label" for="phone">Teléfono / WhatsApp <span class="brief-optional">Opcional</span></label>
                        <input id="phone" name="phone" type="tel" maxlength="40" autocomplete="tel"
                               value="<?= e((string) old('phone')) ?>"
                               class="brief-input <?= $err('phone') ? 'is-invalid' : '' ?>"
                               placeholder="+1 (849) 000-0000">
                        <?php if ($e = $err('phone')): ?>
                            <p class="brief-err"><?= e($e) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="brief-field">
                    <span class="brief-label" id="contact-service-label">¿Qué servicio te interesa? <span class="brief-optional">Opcional</span></span>
                    <div class="brief-chips" role="radiogroup" aria-labelledby="contact-service-label">
                        <?php foreach ($serviceOptions as $opt): ?>
                            <label class="brief-chip">
                                <input type="radio" name="service" value="<?= e($opt) ?>" <?= $selectedService === $opt ? 'checked' : '' ?> data-optional-radio>
                                <span><?= e($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($e = $err('service')): ?>
                        <p class="brief-err"><?= e($e) ?></p>
                    <?php endif; ?>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="message">¿Cómo podemos ayudarte? <span class="req">*</span></label>
                    <textarea id="message" name="message" rows="5" required minlength="10" maxlength="4000"
                              class="brief-input <?= $err('message') ? 'is-invalid' : '' ?>"
                              placeholder="Describe tu proyecto, el reto actual o cuándo te gustaría empezar."
                              data-contact-counter data-contact-required><?= e((string) old('message')) ?></textarea>
                    <div class="brief-meta">
                        <?php if ($e = $err('message')): ?>
                            <span class="brief-err"><?= e($e) ?></span>
                        <?php else: ?>
                            <span class="brief-hint">Mínimo 10 caracteres.</span>
                        <?php endif; ?>
                        <span class="brief-count" data-count-for="message">0 / 4000</span>
                    </div>
                </div>

                <p class="brief-privacy">
                    Al enviar aceptas nuestra <a href="<?= url('/privacy') ?>">política de privacidad</a>. Usamos tus datos solo para responderte.
                </p>

                <div class="brief-nav">
                    <div class="brief-nav__spacer"></div>
                    <button type="submit" class="brief-btn brief-btn--primary" data-contact-submit>
                        <span data-contact-submit-label>Enviar mensaje</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5-5l5 5-5 5"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- ── Direct channels & 48h project brief rail ── -->
        <aside class="contact-rail" aria-label="Canales directos de contacto">
            <div class="contact-rail__inner">
                <h2 class="contact-rail__title">Canales directos</h2>
                <p class="contact-rail__lead">
                    Atención directa desde Santo Domingo para República Dominicana y toda Latinoamérica.
                </p>

                <a class="contact-rail__wa chat-link" href="https://wa.me/<?= kyros_phone_digits() ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp', 'size-5') ?>
                    <span>Abrir WhatsApp</span>
                    <?= icon('arrow-up-right', 'size-4') ?>
                </a>

                <div class="contact-rail__list">
                    <a href="mailto:info@kyrosrd.com" class="contact-rail__row">
                        <span class="contact-rail__bullet" aria-hidden="true"><?= icon('mail', 'size-4') ?></span>
                        <span>
                            <span class="contact-rail__val">info@kyrosrd.com</span>
                            <span class="contact-rail__sub">Correo corporativo · 24 h hábiles</span>
                        </span>
                    </a>

                    <a href="tel:+<?= kyros_phone_digits() ?>" class="contact-rail__row">
                        <span class="contact-rail__bullet" aria-hidden="true"><?= icon('phone', 'size-4') ?></span>
                        <span>
                            <span class="contact-rail__val">+1 <?= KYROS_PHONE ?></span>
                            <span class="contact-rail__sub">Lun – Vie · 9:00–18:00 (GMT-4)</span>
                        </span>
                    </a>
                </div>

                <div class="brief-rail__trust">
                    <p class="brief-rail__trust-item"><?= icon('headset', 'size-4') ?> Mesa SLA 24/7 activa para clientes</p>
                    <p class="brief-rail__trust-item"><?= icon('globe', 'size-4') ?> Presencial en RD · Remoto en LATAM</p>
                    <p class="brief-rail__trust-item"><?= icon('shield', 'size-4') ?> Tus datos son privados</p>
                </div>

                <div class="contact-rail__brief">
                    <h3 class="contact-rail__brief-title">¿Quieres una propuesta en 48 horas?</h3>
                    <p class="contact-rail__brief-desc">
                        Indica el alcance, el plazo y el presupuesto estimado en nuestro cuestionario de 2 minutos.
                    </p>
                    <a href="<?= url('/hablemos#form') ?>" class="contact-rail__brief-link">
                        <span>Describir mi proyecto</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5-5l5 5-5 5"/></svg>
                    </a>
                </div>
            </div>
        </aside>

    </div>
</section>

<script>
(() => {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const btnSubmit = form.querySelector('[data-contact-submit]');
    const submitLbl = form.querySelector('[data-contact-submit-label]');
    const scrollBehavior = () => matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth';

    // Hide the floating quick-contact bubble while the contact section is in view on narrow screens.
    const bindBubbleGuard = () => {
        const shortcut = document.querySelector('[data-bubble]');
        const section = form.closest('.contact-brief') || form;
        if (shortcut && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver(([entry]) => {
                shortcut.classList.toggle('over-brief', entry.isIntersecting);
            });
            observer.observe(section);
        }
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindBubbleGuard, { once: true });
    } else {
        bindBubbleGuard();
    }

    // Allow unchecking an optional service chip by clicking it a second time.
    form.querySelectorAll('[data-optional-radio]').forEach((radio) => {
        let wasChecked = false;
        const label = radio.closest('label');
        label?.addEventListener('pointerdown', () => { wasChecked = radio.checked; });
        radio.addEventListener('click', (e) => {
            if (e.detail > 0 && wasChecked) {
                radio.checked = false;
                wasChecked = false;
            }
        });
    });

    // Live character counter.
    form.querySelectorAll('[data-contact-counter]').forEach((el) => {
        const out = form.querySelector(`[data-count-for="${el.id}"]`);
        if (!out) return;
        const max = Number(el.getAttribute('maxlength')) || 0;
        const upd = () => {
            out.textContent = `${el.value.length} / ${max}`;
            out.classList.toggle('is-near', max > 0 && el.value.length > max * 0.9);
        };
        el.addEventListener('input', upd);
        upd();
    });

    const clearError = (el) => {
        const field = el.closest('.brief-field');
        if (!field) return;
        field.querySelectorAll('[data-contact-js-err]').forEach((n) => n.remove());
        el.classList.remove('is-invalid');
        el.removeAttribute('aria-invalid');
    };

    const showError = (el, msg) => {
        clearError(el);
        const field = el.closest('.brief-field');
        if (!field) return;
        const p = document.createElement('p');
        p.className = 'brief-err';
        p.setAttribute('role', 'alert');
        p.dataset.contactJsErr = '1';
        p.textContent = msg;
        const meta = field.querySelector('.brief-meta');
        if (meta) {
            const hint = meta.querySelector('.brief-hint');
            if (hint) hint.hidden = true;
            meta.prepend(p);
        } else {
            field.appendChild(p);
        }
        el.classList.add('is-invalid');
        el.setAttribute('aria-invalid', 'true');
    };

    form.querySelectorAll('.brief-input').forEach((el) => {
        el.addEventListener('input', () => {
            if (el.classList.contains('is-invalid')) {
                const hint = el.closest('.brief-field')?.querySelector('.brief-hint');
                if (hint) hint.hidden = false;
                clearError(el);
            }
        });
    });

    // Mirrors ContactController::validate — server remains authoritative.
    form.addEventListener('submit', (e) => {
        let firstBad = null;

        form.querySelectorAll('[data-contact-required]').forEach((el) => {
            const v = el.value.trim();
            let msg = '';
            if (!v) {
                msg = 'Este campo es obligatorio.';
            } else if (el.id === 'name' && v.length < 2) {
                msg = 'Por favor ingresa tu nombre completo.';
            } else if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
                msg = 'Ingresa un correo electrónico válido.';
            } else if (el.id === 'message' && v.length < 10) {
                msg = `Cuéntanos un poco más sobre tu proyecto (${v.length}/10 caracteres).`;
            }

            if (msg) {
                firstBad = firstBad || el;
                showError(el, msg);
            } else {
                const hint = el.closest('.brief-field')?.querySelector('.brief-hint');
                if (hint) hint.hidden = false;
                clearError(el);
            }
        });

        if (firstBad) {
            e.preventDefault();
            firstBad.scrollIntoView({ behavior: scrollBehavior(), block: 'center' });
            setTimeout(() => firstBad.focus({ preventScroll: true }), 180);
            return;
        }

        if (btnSubmit) {
            btnSubmit.disabled = true;
            if (submitLbl) submitLbl.textContent = 'Enviando…';
        }
    });
})();
</script>
<?php endif; ?>
