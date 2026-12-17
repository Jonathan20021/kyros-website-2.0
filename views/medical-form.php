<?php
require_once base_path('views/partials/icons.php');

$status     = flash('med_status');
$generalErr = flash('med_error');
$errors     = flash('med_errors') ?: [];
$ref        = flash('med_ref');
$sentName   = flash('med_name');
$sentPlan   = flash('med_plan');
$clientMail = flash('med_client_mail');

/** Field error helper. */
$err = fn(string $f): string => $errors[$f] ?? '';

// ── Rehydrate after a validation bounce ──────────────────────
$oldExtras  = array_filter(explode(',', (string) old('extras')));
$oldSocials = json_decode((string) old('socials'), true) ?: [];
$oldClinics = json_decode((string) old('clinics'), true) ?: [];

// The price cards link here as ?plan=chequeo-completo. A previous attempt's
// choice always wins over the query string.
$queryPlan = (string) ($_GET['plan'] ?? '');
if (!isset($plans[$queryPlan])) $queryPlan = '';
$selectedPlan = (string) old('plan', $queryPlan);

// Always render at least one consultorio card; a blank one is the starting state.
if (!$oldClinics) {
    $oldClinics = [[
        'name' => '', 'address' => '', 'suite' => '', 'phone' => '', 'maps' => '',
        // Lun–Vie 08:00–17:00 is the schedule most consultorios actually keep —
        // pre-filling it saves 14 inputs for the majority of doctors.
        'sched' => array_fill_keys(['lun', 'mar', 'mie', 'jue', 'vie'], ['from' => '08:00', 'to' => '17:00']),
    ]];
}

$logoKept     = (string) old('logo_url');
$portraitKept = (string) old('portrait_url');

/**
 * One consultorio card. Shared by the server-rendered list and the <template>
 * the "Agregar consultorio" button clones, so the two can never diverge —
 * the template just passes '__i__' as the index for JS to substitute.
 */
$renderClinic = function ($idx, array $c) use ($days) {
    $n = "clinics[{$idx}]";
    $sched = is_array($c['sched'] ?? null) ? $c['sched'] : [];
    ?>
    <div class="med-clinic" data-clinic>
        <div class="med-clinic__head">
            <span class="med-clinic__badge" aria-hidden="true"><?= icon('map-pin', 'size-5') ?></span>
            <h3 class="med-clinic__title">Consultorio <span data-clinic-num><?= (int) $idx + 1 ?></span></h3>
            <button type="button" class="med-clinic__remove" data-clinic-remove title="Quitar este consultorio">
                <?= icon('trash', 'size-4') ?>
                <span>Quitar</span>
            </button>
        </div>

        <div class="brief-grid-2">
            <div class="brief-field">
                <label for="clinic-<?= $idx ?>-name" class="brief-label">Centro médico o consultorio <span class="req">*</span></label>
                <input type="text" id="clinic-<?= $idx ?>-name" name="<?= $n ?>[name]" class="brief-input" maxlength="160"
                       placeholder="Centro Médico Real" value="<?= e((string) ($c['name'] ?? '')) ?>">
            </div>
            <div class="brief-field">
                <label for="clinic-<?= $idx ?>-suite" class="brief-label">Consultorio / suite <span class="brief-optional">Opcional</span></label>
                <input type="text" id="clinic-<?= $idx ?>-suite" name="<?= $n ?>[suite]" class="brief-input" maxlength="60"
                       placeholder="Suite 304, tercer piso" value="<?= e((string) ($c['suite'] ?? '')) ?>">
            </div>
        </div>

        <div class="brief-field">
            <label for="clinic-<?= $idx ?>-address" class="brief-label">Dirección</label>
            <input type="text" id="clinic-<?= $idx ?>-address" name="<?= $n ?>[address]" class="brief-input" maxlength="300"
                   placeholder="Calle, número y sector" value="<?= e((string) ($c['address'] ?? '')) ?>">
        </div>

        <div class="brief-grid-2">
            <div class="brief-field">
                <label for="clinic-<?= $idx ?>-phone" class="brief-label">Teléfono de este consultorio <span class="brief-optional">Opcional</span></label>
                <input type="tel" id="clinic-<?= $idx ?>-phone" name="<?= $n ?>[phone]" class="brief-input" maxlength="40"
                       placeholder="(809) 000-0000" value="<?= e((string) ($c['phone'] ?? '')) ?>">
            </div>
            <div class="brief-field">
                <label for="clinic-<?= $idx ?>-maps" class="brief-label">Enlace de Google Maps <span class="brief-optional">Opcional</span></label>
                <input type="text" id="clinic-<?= $idx ?>-maps" name="<?= $n ?>[maps]" class="brief-input" maxlength="500"
                       placeholder="Pega aquí el enlace de tu ubicación" value="<?= e((string) ($c['maps'] ?? '')) ?>">
            </div>
        </div>

        <div class="med-sched">
            <div class="med-sched__head">
                <span class="brief-label" style="margin-bottom:0;">Horario de consulta</span>
                <button type="button" class="med-sched__copy" data-sched-copy>Copiar el primer horario a los días activos</button>
            </div>

            <div class="med-sched__rows">
                <?php foreach ($days as $key => [$short, $full]):
                    $on   = !empty($sched[$key]['from']) && !empty($sched[$key]['to']);
                    $from = (string) ($sched[$key]['from'] ?? '08:00');
                    $to   = (string) ($sched[$key]['to']   ?? '17:00');
                ?>
                    <div class="med-sched__row <?= $on ? 'is-on' : '' ?>" data-sched-row>
                        <label class="med-sched__toggle">
                            <input type="checkbox" name="<?= $n ?>[sched][<?= e($key) ?>][on]" value="1" <?= $on ? 'checked' : '' ?> data-sched-on>
                            <span class="med-sched__box"><?= icon('check', 'w-3 h-3') ?></span>
                            <span class="med-sched__day"><?= e($full) ?></span>
                        </label>
                        <div class="med-sched__times">
                            <input type="time" name="<?= $n ?>[sched][<?= e($key) ?>][from]" value="<?= e($from) ?>" aria-label="<?= e($full) ?> desde">
                            <span class="med-sched__dash">a</span>
                            <input type="time" name="<?= $n ?>[sched][<?= e($key) ?>][to]" value="<?= e($to) ?>" aria-label="<?= e($full) ?> hasta">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php
};
?>

<?php if ($status === 'success'): ?>
<!-- ════════════════════════════════════════════════════════════
     SUCCESS — replaces the form entirely
     ════════════════════════════════════════════════════════════ -->
<section id="gracias" data-nav-theme="dark" class="project-confirmation tw-page-hero min-h-[78vh] flex items-center">
    <?php partial('page-hero-bg'); ?>
    <div class="relative z-10 max-w-[760px] mx-auto px-5 sm:px-8 text-center">
        <span class="brief-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6L9 17l-5-5" class="brief-check__path"/>
            </svg>
        </span>
        <h1 class="text-balance mt-8 text-[clamp(32px,4.8vw,58px)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
            Gracias<?= $sentName ? ', ' . e($sentName) : '' ?>.<br>
            <span class="text-display-accent text-[#8cb8ff]">Ya tenemos tu historia clínica digital.</span>
        </h1>
        <p class="mt-5 text-[16px] leading-[1.65] max-w-[560px] mx-auto text-[#d3d5dd]">
            Revisamos tu información y te contactamos en <strong class="text-white">menos de 24 horas hábiles</strong>
            con la propuesta<?= $sentPlan && isset($plans[$sentPlan]) ? ' del plan <strong class="text-white">' . e($plans[$sentPlan]['name']) . '</strong>' : '' ?> y el calendario de trabajo.
        </p>

        <?php if ($ref): ?>
            <div class="mt-8 inline-flex items-center gap-3 rounded-2xl border border-white/15 bg-white/[0.06] px-5 py-3">
                <span class="text-[12.5px] uppercase tracking-[0.12em] text-white/60">Tu referencia</span>
                <span class="font-mono text-[15px] font-bold text-[#8cb8ff]"><?= e($ref) ?></span>
            </div>
        <?php endif; ?>

        <p class="mt-5 text-[13.5px] text-white/60">
            <?php if ($clientMail === '1'): ?>
                Te enviamos una copia por correo. Si no la ves, revisa la carpeta de spam.
            <?php else: ?>
                Guarda esta referencia: no pudimos enviarte la copia por correo, pero tu solicitud sí quedó registrada.
            <?php endif; ?>
        </p>

        <div class="mt-10 flex flex-wrap gap-4 justify-center">
            <?= tw_btn('Volver Al Servicio', url('/services/medical-websites'), 'blue', 'arrow') ?>
            <?= tw_btn('Volver Al Inicio', url('/'), 'white', 'arrow') ?>
        </div>
    </div>
</section>

<?php else: ?>
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>
    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="tw-badge-dark">Mi página médica</span>
        <h1 class="mx-auto mt-5 max-w-[860px] text-balance text-white">
            <span class="block text-[clamp(34px,5vw,62px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                Cuéntanos sobre
            </span>
            <span class="text-display-accent mt-1 block text-[clamp(40px,5.6vw,70px)] leading-[1.05] text-[#8cb8ff]">
                tu práctica médica
            </span>
        </h1>
        <p class="mx-auto mt-4 max-w-[600px] text-[16px] leading-[1.6] text-[#d3d5dd]">
            Completa los cinco pasos en unos 10 minutos. Tu avance se guarda automáticamente en este navegador.
        </p>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     FORM
     ════════════════════════════════════════════════════════════ -->
<section id="form" data-nav-theme="light" class="project-brief medical-brief">
    <div class="brief-shell">

        <!-- ── Sticky rail (desktop) ── -->
        <aside class="brief-rail" aria-hidden="true">
            <div class="brief-rail__inner">
                <ol class="brief-rail__list" data-med-rail aria-label="Pasos de la solicitud"></ol>
                <div class="brief-rail__trust">
                    <p class="brief-rail__trust-item"><?= icon('clock', 'size-4') ?> Unos 10 minutos</p>
                    <p class="brief-rail__trust-item"><?= icon('mail', 'size-4') ?> Respuesta en 24 h hábiles</p>
                    <p class="brief-rail__trust-item"><?= icon('stethoscope', 'size-4') ?> Solo datos profesionales</p>
                </div>
            </div>
        </aside>

        <!-- ── Form column ── -->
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
                <span>Revisa los campos marcados para continuar.</span>
            </div>
        <?php endif; ?>

        <form id="med-form" <?= ($errors || $generalErr) ? 'data-returned' : '' ?> method="POST" action="<?= url('/mi-pagina-medica') ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <!-- honeypot -->
            <div class="hp-field" aria-hidden="true">
                <label for="fax">No llenar</label>
                <input type="text" id="fax" name="fax" tabindex="-1" autocomplete="off">
            </div>

            <!-- Progress: only meaningful once JS turns this into a wizard -->
            <div class="brief-progress" data-med-progress hidden>
                <div class="brief-progress__head">
                    <span class="brief-progress__count" data-med-count aria-live="polite" aria-atomic="true">Paso 1 de 5</span>
                    <span class="med-save-status" data-med-saved hidden><?= icon('check-circle', 'size-4') ?> Avance guardado</span>
                    <span class="brief-progress__pct" data-med-pct>20%</span>
                </div>
                <div class="brief-progress__bar"><span class="brief-progress__fill" data-med-fill></span></div>
            </div>

            <!-- ══════════════ STEP 1 — IDENTIDAD ══════════════ -->
            <fieldset class="brief-step" data-step="1">
                <legend class="brief-step__legend">
                    <span class="brief-step__num">1</span>
                    <span>
                        <span class="brief-step__title">Tu perfil profesional</span>
                        <span class="brief-step__hint">Escribe tu nombre y especialidad tal como quieres que los vean tus pacientes.</span>
                    </span>
                </legend>

                <div class="med-name-row">
                    <div class="brief-field">
                        <label class="brief-label" for="title_prefix">Título</label>
                        <select id="title_prefix" name="title_prefix" class="brief-input">
                            <?php foreach ($prefixes as $p): ?>
                                <option value="<?= e($p) ?>" <?= old('title_prefix', 'Dr.') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="full_name">Nombre completo <span class="req">*</span></label>
                        <input type="text" id="full_name" name="full_name" class="brief-input <?= $err('full_name') ? 'is-invalid' : '' ?>"
                               placeholder="Juan Pérez Martínez" maxlength="160" autocomplete="name"
                               value="<?= e((string) old('full_name')) ?>" data-med-required>
                        <?php if ($e = $err('full_name')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                    </div>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="specialty">Especialidad <span class="req">*</span></label>
                    <select id="specialty" name="specialty" class="brief-input <?= $err('specialty') ? 'is-invalid' : '' ?>" data-med-required data-med-specialty>
                        <option value="">Selecciona tu especialidad…</option>
                        <?php foreach ($specialties as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= old('specialty') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($e = $err('specialty')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                </div>

                <div class="brief-field" data-med-specialty-other <?= old('specialty') === 'otra' ? '' : 'hidden' ?>>
                    <label class="brief-label" for="specialty_other">¿Cuál es tu especialidad? <span class="req">*</span></label>
                    <input type="text" id="specialty_other" name="specialty_other" class="brief-input <?= $err('specialty_other') ? 'is-invalid' : '' ?>"
                           placeholder="Escríbela tal como quieres que aparezca" maxlength="160"
                           value="<?= e((string) old('specialty_other')) ?>">
                    <?php if ($e = $err('specialty_other')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="subspecialty">Subespecialidad <span class="brief-optional">Opcional</span></label>
                    <input type="text" id="subspecialty" name="subspecialty" class="brief-input"
                           placeholder="Cardiología intervencionista" maxlength="200"
                           value="<?= e((string) old('subspecialty')) ?>">
                    <p class="brief-hint" style="margin-top:6px;">Si atiendes varias, sepáralas con comas.</p>
                </div>

                <div class="brief-grid-2">
                    <div class="brief-field">
                        <label class="brief-label" for="license">Exequátur / colegiatura <span class="brief-optional">Opcional</span></label>
                        <input type="text" id="license" name="license" class="brief-input"
                               placeholder="Ej: 123456" maxlength="60" value="<?= e((string) old('license')) ?>">
                        <p class="brief-hint" style="margin-top:6px;">Inclúyelo si deseas publicarlo.</p>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="years_experience">Años de experiencia <span class="brief-optional">Opcional</span></label>
                        <input type="text" id="years_experience" name="years_experience" class="brief-input"
                               placeholder="Ej: 12" maxlength="20" inputmode="numeric" value="<?= e((string) old('years_experience')) ?>">
                    </div>
                </div>
            </fieldset>

            <!-- ══════════════ STEP 2 — CONTACTO ══════════════ -->
            <fieldset class="brief-step" data-step="2">
                <legend class="brief-step__legend">
                    <span class="brief-step__num">2</span>
                    <span>
                        <span class="brief-step__title">Datos de contacto</span>
                        <span class="brief-step__hint">Indica qué canales de contacto quieres publicar en tu página.</span>
                    </span>
                </legend>

                <div class="brief-grid-2">
                    <div class="brief-field">
                        <label class="brief-label" for="email">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="email" name="email" class="brief-input <?= $err('email') ? 'is-invalid' : '' ?>"
                               placeholder="doctor@ejemplo.com" maxlength="180" autocomplete="email"
                               value="<?= e((string) old('email')) ?>" data-med-required>
                        <?php if ($e = $err('email')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="phone">Teléfono <span class="req">*</span></label>
                        <input type="tel" id="phone" name="phone" class="brief-input <?= $err('phone') ? 'is-invalid' : '' ?>"
                               placeholder="(809) 000-0000" maxlength="40" autocomplete="tel"
                               value="<?= e((string) old('phone')) ?>" data-med-required>
                        <?php if ($e = $err('phone')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="whatsapp">WhatsApp <span class="brief-optional">Si es distinto</span></label>
                        <input type="tel" id="whatsapp" name="whatsapp" class="brief-input"
                               placeholder="(829) 000-0000" maxlength="40" value="<?= e((string) old('whatsapp')) ?>">
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="city">Ciudad / provincia <span class="brief-optional">Opcional</span></label>
                        <input type="text" id="city" name="city" class="brief-input"
                               placeholder="Santo Domingo, D.N." maxlength="120" value="<?= e((string) old('city')) ?>">
                    </div>
                </div>

                <div class="brief-field">
                    <span class="brief-label">¿Tienes dominio propio? <span class="brief-optional">Opcional</span></span>
                    <div class="brief-chips">
                        <?php foreach ($domains as $key => $label): ?>
                            <label class="brief-chip">
                                <input type="radio" name="domain_status" value="<?= e($key) ?>" <?= old('domain_status') === $key ? 'checked' : '' ?> data-med-domain>
                                <span><?= e($label) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="brief-field" data-med-domain-name <?= old('domain_status') === 'tengo' ? '' : 'hidden' ?>>
                    <label class="brief-label" for="domain_name">¿Cuál es tu dominio?</label>
                    <input type="text" id="domain_name" name="domain_name" class="brief-input"
                           placeholder="drjuanperez.com" maxlength="180" value="<?= e((string) old('domain_name')) ?>">
                </div>

                <div class="brief-field">
                    <span class="brief-label">Redes sociales <span class="brief-optional">Opcional</span></span>
                    <p class="brief-hint" style="margin-bottom:10px;">Las enlazamos desde tu sitio. Deja en blanco las que no uses.</p>
                    <div class="med-socials">
                        <?php foreach ($networks as $key => [$label, $placeholder]): ?>
                            <div class="med-social">
                                <span class="med-social__label"><?= e($label) ?></span>
                                <input type="text" name="social[<?= e($key) ?>]" class="brief-input"
                                       placeholder="<?= e($placeholder) ?>" maxlength="200"
                                       value="<?= e((string) ($oldSocials[$key] ?? '')) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </fieldset>

            <!-- ══════════════ STEP 3 — TU PERFIL ══════════════ -->
            <fieldset class="brief-step" data-step="3">
                <legend class="brief-step__legend">
                    <span class="brief-step__num">3</span>
                    <span>
                        <span class="brief-step__title">Tu trayectoria</span>
                        <span class="brief-step__hint">Cuéntales a tus pacientes qué experiencia tienes y qué servicios ofreces.</span>
                    </span>
                </legend>

                <div class="brief-field">
                    <label class="brief-label" for="bio">Biografía <span class="req">*</span></label>
                    <textarea id="bio" name="bio" rows="5" class="brief-input <?= $err('bio') ? 'is-invalid' : '' ?>"
                              placeholder="Ej: Soy cardiólogo con 15 años de experiencia. Me especializo en el manejo de hipertensión y prevención cardiovascular. Atiendo a mis pacientes con el tiempo que necesitan, sin prisas…"
                              maxlength="3000" data-med-counter data-med-required><?= e((string) old('bio')) ?></textarea>
                    <div class="brief-meta">
                        <?php if ($e = $err('bio')): ?>
                            <span class="brief-err"><?= e($e) ?></span>
                        <?php else: ?>
                            <span class="brief-hint">Escribe al menos 40 caracteres.</span>
                        <?php endif; ?>
                        <span class="brief-count" data-count-for="bio">0 / 3000</span>
                    </div>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="career">Formación y carrera profesional <span class="brief-optional">Recomendado</span></label>
                    <textarea id="career" name="career" rows="4" class="brief-input"
                              placeholder="Ej:&#10;· Doctor en Medicina — UNPHU, 2008&#10;· Residencia en Cardiología — Hospital Salvador B. Gautier, 2013&#10;· Fellowship en Hemodinamia — España, 2015&#10;· Miembro de la Sociedad Dominicana de Cardiología"
                              maxlength="3000"><?= e((string) old('career')) ?></textarea>
                    <p class="brief-hint" style="margin-top:6px;">Una línea por cada estudio, cargo o certificación.</p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="services_offered">Servicios y procedimientos que ofreces <span class="brief-optional">Recomendado</span></label>
                    <textarea id="services_offered" name="services_offered" rows="4" class="brief-input"
                              placeholder="Ej:&#10;· Consulta cardiológica&#10;· Electrocardiograma&#10;· Prueba de esfuerzo&#10;· Ecocardiograma doppler&#10;· Monitoreo Holter 24h"
                              maxlength="3000"><?= e((string) old('services_offered')) ?></textarea>
                    <p class="brief-hint" style="margin-top:6px;">Escribe un servicio por línea.</p>
                </div>

                <div class="brief-grid-2">
                    <div class="brief-field">
                        <label class="brief-label" for="insurances">Seguros y ARS que aceptas <span class="brief-optional">Opcional</span></label>
                        <textarea id="insurances" name="insurances" rows="3" class="brief-input"
                                  placeholder="Ej: Humano, ARS Palic, Senasa, Universal, Mapfre Salud…"
                                  maxlength="1000"><?= e((string) old('insurances')) ?></textarea>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="languages">Idiomas en que atiendes <span class="brief-optional">Opcional</span></label>
                        <input type="text" id="languages" name="languages" class="brief-input"
                               placeholder="Español, inglés, francés…" maxlength="200" value="<?= e((string) old('languages')) ?>">
                    </div>
                </div>

                <!-- Uploads -->
                <div class="brief-field">
                    <span class="brief-label">Tu logo y tu foto <span class="brief-optional">Opcional</span></span>
                    <p class="brief-hint" style="margin-bottom:12px;">JPG, PNG o WebP de hasta 5 MB por imagen. Si vuelves más tarde, tendrás que adjuntarlas de nuevo.</p>

                    <div class="med-uploads">
                        <?php foreach ([
                            ['field' => 'logo',     'kept' => $logoKept,     'keptName' => 'logo_kept',     'label' => 'Logo',           'hint' => 'Tu marca o el logo de tu consultorio'],
                            ['field' => 'portrait', 'kept' => $portraitKept, 'keptName' => 'portrait_kept', 'label' => 'Foto de perfil', 'hint' => 'Preferiblemente con bata, fondo claro'],
                        ] as $u): ?>
                            <div class="med-drop <?= $u['kept'] ? 'has-file' : '' ?>" data-drop>
                                <input type="file" name="<?= e($u['field']) ?>" id="med-<?= e($u['field']) ?>" accept="image/jpeg,image/png,image/webp,image/avif" data-drop-input>
                                <input type="hidden" name="<?= e($u['keptName']) ?>" value="<?= e($u['kept']) ?>" data-drop-kept>

                                <label for="med-<?= e($u['field']) ?>" class="med-drop__zone">
                                    <span class="med-drop__icon"><?= icon('upload', 'w-5 h-5') ?></span>
                                    <span class="med-drop__label"><?= e($u['label']) ?></span>
                                    <span class="med-drop__hint"><?= e($u['hint']) ?></span>
                                    <span class="med-drop__action">Elegir archivo o arrastrarlo aquí</span>
                                </label>

                                <div class="med-drop__preview" data-drop-preview>
                                    <img src="<?= $u['kept'] ? e(med_asset_url($u['kept'])) : '' ?>" alt="" data-drop-img>
                                    <div class="med-drop__file">
                                        <span class="med-drop__name" data-drop-name><?= $u['kept'] ? 'Imagen cargada' : '' ?></span>
                                        <button type="button" class="med-drop__clear" data-drop-clear>Quitar</button>
                                    </div>
                                </div>
                                <?php if ($e = $err($u['field'])): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </fieldset>

            <!-- ══════════════ STEP 4 — CONSULTORIOS ══════════════ -->
            <fieldset class="brief-step" data-step="4">
                <legend class="brief-step__legend">
                    <span class="brief-step__num">4</span>
                    <span>
                        <span class="brief-step__title">Consultorios y horarios</span>
                        <span class="brief-step__hint">Añade cada centro donde atiendes y marca los días de consulta.</span>
                    </span>
                </legend>

                <?php if ($e = $err('clinics')): ?><p class="brief-err" style="margin-bottom:12px;"><?= e($e) ?></p><?php endif; ?>

                <div data-clinic-list>
                    <?php foreach ($oldClinics as $i => $c) $renderClinic($i, $c); ?>
                </div>

                <button type="button" class="med-add" data-clinic-add>
                    <?= icon('plus', 'w-4 h-4') ?>
                    Agregar otro consultorio
                </button>

                <template data-clinic-template>
                    <?php $renderClinic('__i__', ['name' => '', 'address' => '', 'suite' => '', 'phone' => '', 'maps' => '', 'sched' => []]); ?>
                </template>
            </fieldset>

            <!-- ══════════════ STEP 5 — PLAN ══════════════ -->
            <fieldset class="brief-step" data-step="5">
                <legend class="brief-step__legend">
                    <span class="brief-step__num">5</span>
                    <span>
                        <span class="brief-step__title">Elige tu plan</span>
                        <span class="brief-step__hint">Puedes ajustar tu elección con el equipo de KYROS antes de contratar.</span>
                    </span>
                </legend>

                <div class="brief-field">
                    <span class="brief-label">Plan para tu página <span class="req">*</span></span>
                    <div class="med-plan-pick">
                        <?php foreach ($plans as $key => $p): ?>
                            <label class="med-pick">
                                <input type="radio" name="plan" value="<?= e($key) ?>" <?= $selectedPlan === $key ? 'checked' : '' ?> data-med-required-group="plan">
                                <span class="med-pick__box">
                                    <span class="med-pick__tick" aria-hidden="true"><?= icon('check', 'w-3 h-3') ?></span>
                                    <?php if ($p['popular']): ?><span class="med-pick__flag">Más pedido</span><?php endif; ?>
                                    <span class="med-pick__name"><?= e($p['name']) ?></span>
                                    <span class="med-pick__price"><?= e(MedicalSiteController::formatDop($p['price'])) ?></span>
                                    <span class="med-pick__billing"><?= !empty($p['price_monthly']) ? '+ '.e(MedicalSiteController::formatDop($p['price_monthly'])).' al mes' : e(ucfirst($p['unit'])) ?></span>
                                    <span class="med-pick__desc"><?= e($p['blurb']) ?></span>
                                    <span class="med-pick__meta"><?= e($p['pages']) ?><br>Entrega en <?= e($p['delivery']) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($e = $err('plan')): ?><p class="brief-err"><?= e($e) ?></p><?php endif; ?>
                    <p class="brief-hint" style="margin-top:10px;">
                        ¿Dudas entre dos? <a href="<?= url('/services/medical-websites#planes') ?>" target="_blank" rel="noopener" style="color: var(--ink); text-decoration: underline; text-underline-offset: 2px;">Compara los planes</a> y vuelve: guardamos lo que llevas escrito.
                    </p>
                </div>

                <div class="brief-field">
                    <span class="brief-label">Funciones adicionales <span class="brief-optional">Elige las que te interesen</span></span>
                    <div class="med-extras brief-cards">
                        <?php
                        $symbols = [
                            'agenda' => 'calendar', 'blog' => 'file-text', 'galeria' => 'layers',
                            'antes-despues' => 'eye', 'testimonios' => 'message', 'video' => 'play',
                            'bilingue' => 'globe', 'telemedicina' => 'stethoscope', 'pagos' => 'briefcase',
                            'newsletter' => 'mail', 'faq' => 'lightbulb', 'seguros' => 'shield',
                        ];
                        foreach ($extras as $key => [$label, $desc]): ?>
                            <label class="brief-card">
                                <input type="checkbox" name="extras[]" value="<?= e($key) ?>" <?= in_array($key, $oldExtras, true) ? 'checked' : '' ?>>
                                <span class="brief-card__box">
                                    <span class="brief-symbol" aria-hidden="true"><?= icon($symbols[$key] ?? 'plus', 'size-6') ?></span>
                                    <span class="brief-card__tick" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                                    </span>
                                    <span class="brief-card__label"><?= e($label) ?></span>
                                    <span class="brief-card__desc"><?= e($desc) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="brief-field">
                    <span class="brief-label">¿Cómo prefieres recibir las citas? <span class="brief-optional">Opcional</span></span>
                    <div class="brief-chips">
                        <?php foreach ($booking as $key => $label): ?>
                            <label class="brief-chip">
                                <input type="radio" name="booking" value="<?= e($key) ?>" <?= old('booking') === $key ? 'checked' : '' ?>>
                                <span><?= e($label) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="brief-field">
                    <span class="brief-label">¿Para cuándo la necesitas? <span class="brief-optional">Opcional</span></span>
                    <div class="brief-chips">
                        <?php foreach ($launch as $key => $label): ?>
                            <label class="brief-chip">
                                <input type="radio" name="launch_when" value="<?= e($key) ?>" <?= old('launch_when') === $key ? 'checked' : '' ?>>
                                <span><?= e($label) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="design_refs">Páginas que te gustan <span class="brief-optional">Opcional</span></label>
                    <input type="text" id="design_refs" name="design_refs" class="brief-input"
                           placeholder="Pega una o dos direcciones de webs que te gusten" maxlength="500"
                           value="<?= e((string) old('design_refs')) ?>">
                    <p class="brief-hint" style="margin-top:6px;">Puedes incluir referencias de cualquier sector.</p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="notes">Algo más que debamos saber <span class="brief-optional">Opcional</span></label>
                    <textarea id="notes" name="notes" rows="3" class="brief-input"
                              placeholder="Cualquier detalle: convenios, otro idioma, una fecha importante, algo que no te gustó de una web anterior…"
                              maxlength="2000"><?= e((string) old('notes')) ?></textarea>
                </div>

                <p class="brief-privacy">
                    Al enviar aceptas nuestra <a href="<?= url('/privacy') ?>">política de privacidad</a>. Usamos tu información únicamente para construir tu sitio y contactarte; no la compartimos con terceros.
                </p>
            </fieldset>

            <!-- Nav — JS swaps in Atrás/Continuar; without JS it's a single submit -->
            <div class="brief-nav">
                <button type="button" class="brief-btn brief-btn--ghost" data-med-prev hidden>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m5 5l-5-5 5-5"/></svg>
                    Atrás
                </button>
                <div class="brief-nav__spacer"></div>
                <button type="button" class="brief-btn brief-btn--primary" data-med-next hidden>
                    Continuar
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-5-5l5 5-5 5"/></svg>
                </button>
                <button type="submit" class="brief-btn brief-btn--primary" data-med-submit>
                    <span data-med-submit-label>Enviar mi solicitud</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-5-5l5 5-5 5"/></svg>
                </button>
            </div>
        </form>
        </div><!-- /brief-main -->
    </div>
</section>
<?php endif; ?>
