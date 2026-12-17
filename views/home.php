<?php
require_once base_path('views/partials/icons.php');

$pinnedFeatures = [
    [
        'title' => 'Análisis de tus procesos',
        'desc'  => 'Observamos cómo trabaja tu equipo, identificamos los pasos manuales que consumen más tiempo y acordamos qué automatizar primero.',
    ],
    [
        'title' => 'Rendimiento bajo carga',
        'desc'  => 'Simulamos las horas de mayor actividad para medir los tiempos de respuesta y corregir las consultas que ralentizan el sistema.',
    ],
    [
        'title' => 'Diseño para cada dispositivo',
        'desc'  => 'Probamos las tareas diarias en los equipos que usa tu personal, desde las pantallas de recepción hasta los celulares en campo.',
    ],
    [
        'title' => 'Crecimiento del sistema',
        'desc'  => 'Separamos el sistema en módulos para que puedas sumar sucursales, usuarios e integraciones sin rehacer la plataforma.',
    ],
    [
        'title' => 'Seguridad desde el diseño',
        'desc'  => 'Definimos quién puede ver o cambiar cada dato, ciframos la información sensible y registramos los accesos para auditoría.',
    ],
    [
        'title' => 'Control del código y los datos',
        'desc'  => 'Te entregamos el código, la documentación y los accesos para que puedas administrar la plataforma y decidir cómo evoluciona.',
    ],
];

$homeFaqsList = [
    ['¿Cuánto tarda un proyecto típico?', 'Depende del alcance, pero un MVP o sistema empresarial suele tomar entre 6 y 12 semanas. Tras nuestra sesión gratuita de descubrimiento te entregamos en 48 horas una propuesta formal con arquitectura, hitos por sprint y presupuesto cerrado.'],
    ['¿Trabajan con empresas medianas y grandes operaciones?', 'Sí. Trabajamos tanto con empresas en expansión como con operaciones críticas (hospitales, BPOs, firmas financieras y grupos empresariales) que requieren ingeniería senior, seguridad y acuerdos SLA.'],
    ['¿El código fuente y la infraestructura quedan a nuestro nombre?', '100%. Todo el software a medida, repositorios, bases de datos y documentación técnica pertenecen a tu empresa sin ataduras ni licencias ocultas por usuario.'],
    ['¿Qué incluye el soporte técnico 24/7 con SLA?', 'Acceso directo a nuestra plataforma KyDesk, monitoreo proactivo de servidores y redes, tiempos de respuesta garantizados por contrato según severidad y visitas técnicas presenciales en República Dominicana.'],
    ['¿Pueden auditar o modernizar un sistema existente?', 'Por supuesto. Ejecutamos auditorías de código, bases de datos, ciberseguridad (pentesting) y redes físicas para migrar o modernizar tu plataforma sin detener la operación diaria.'],
];

?>
<section class="orbit" data-nav-theme="dark" aria-labelledby="orbit-title">
    <div class="orbit-stars" aria-hidden="true"><img src="<?= asset('plates/caribe.webp') ?>" alt="" width="2022" height="778"></div>
    <div class="orbit-scene" aria-hidden="true">
        <img class="orbit-earth" src="<?= asset('plates/caribe.webp') ?>" alt="" width="2022" height="778" fetchpriority="high">
        <canvas class="orbit-flight"></canvas>
    </div>
    <div class="orbit-copy">
        <div class="intro orbit-tag">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="8"/><ellipse cx="12" cy="12" rx="12" ry="3.6" transform="rotate(-35 12 12)"/>
            </svg>
            Soluciones tecnológicas desde 2016
        </div>
        <h1 id="orbit-title"><span>Ingeniería digital</span><br><em>a tu medida.</em></h1>
        <p class="intro" style="--intro-delay:180ms">Desarrollamos software con IA, protegemos tus datos y mantenemos tu infraestructura en marcha las 24 horas.</p>
        <div class="intro orbit-actions" style="--intro-delay:260ms">
            <a href="<?= url('/hablemos') ?>">Iniciar proyecto
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg>
            </a>
            <a href="<?= url('/proyectos') ?>">Ver proyectos</a>
        </div>
    </div>
    <div class="orbit-foot">
        <div class="orbit-location">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2"/><path d="M12 0v6m0 12v6M0 12h6m12 0h6"/></svg>
            Santo Domingo, RD
            <time data-local-time></time>
        </div>
        <button class="orbit-toggle" type="button" hidden aria-label="Pausar animación de portada">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
                <path d="M6 4h4v16H6zm8 0h4v16h-4z"/>
                <path d="M6 3v18l14-9z"/>
            </svg>
        </button>
        <a href="#soluciones">Explorar
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18m-7-7 7 7 7-7"/></svg>
        </a>
    </div>
</section>

<section id="soluciones" data-nav-theme="dark" aria-labelledby="solutions-title">
    <div data-hero-showreel class="studio">
        <div class="studio-head">
            <h2 id="solutions-title" class="ky-title">Software <em>en acción.</em></h2>
            <div role="tablist" aria-label="Ejemplos de software">
                <?php foreach (['Salud', 'Nómina', 'Seguridad', 'Finanzas'] as $i => $tab): ?>
                    <button type="button" role="tab" data-reel-tab id="tab-<?= $i ?>" aria-controls="scene-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? 0 : -1 ?>"><?= e($tab) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="studio-preview">
            <div class="studio-chrome"><span aria-hidden="true"></span>Vista de demostración <span>Datos ilustrativos</span></div>
            <!-- SCENE 1: SCH Médicos -->
            <div role="tabpanel" id="scene-0" aria-labelledby="tab-0" data-reel-scene class="grid gap-3.5 text-left lg:grid-cols-12">
                <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-gradient-to-br from-[#0c1d44] via-[#071430] to-[#040c1f] p-5 text-white lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-[10.5px] uppercase tracking-[0.14em] text-[#7fb0ff]">Ingeniería hospitalaria · Ejemplo</span>
                            <h3 class="mt-1 text-[20px] font-bold tracking-[-0.02em] sm:text-[23px]">Instalación y soporte de equipos médicos</h3>
                        </div>
                        <span class="rounded-full bg-[#0056fb] px-3 py-1 text-[11px] font-bold text-white shadow">Seguimiento</span>
                    </div>

                    <div class="my-4 rounded-xl border border-white/10 bg-[#030b1d]/75 p-3.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-white/60">Órdenes atendidas</span>
                            <span class="font-mono font-bold text-emerald-300">99.96% en línea</span>
                        </div>
                        <svg viewBox="0 0 460 82" class="mt-2 h-[74px] w-full overflow-visible">
                            <defs>
                                <linearGradient id="heroSpline1" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.42"/>
                                    <stop offset="100%" stop-color="#0056fb" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <line x1="0" y1="22" x2="460" y2="22" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4"/>
                            <line x1="0" y1="52" x2="460" y2="52" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4"/>
                            <path d="M0,66 C48,60 76,34 126,38 C176,42 208,16 262,22 C316,28 352,8 404,14 C428,17 444,10 460,8 L460,80 L0,80 Z" fill="url(#heroSpline1)"/>
                            <path d="M0,66 C48,60 76,34 126,38 C176,42 208,16 262,22 C316,28 352,8 404,14 C428,17 444,10 460,8" pathLength="1" fill="none" stroke="#38bdf8" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="262" cy="22" r="4" fill="#ffffff" stroke="#0056fb" stroke-width="2.5"/>
                            <circle cx="404" cy="14" r="4.5" fill="#34d399" stroke="#ffffff" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5 text-[11.5px]">
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Respuesta</span><strong class="text-white">0.4 seg</strong></div>
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Control de acceso</span><strong class="text-emerald-300">RBAC + MFA</strong></div>
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Propiedad del código</span><strong class="text-[#8cb8ff]">100% del cliente</strong></div>
                    </div>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    <div class="flex items-center justify-between rounded-2xl bg-[#fbf5db] p-4 text-[#010d23]">
                        <div>
                            <span class="rounded-full bg-[#010d23] px-2.5 py-0.5 text-[10px] font-bold text-white">IMPACTO OPERATIVO</span>
                            <div class="mt-2 text-[42px] font-black leading-none tracking-[-0.04em]">−40%</div>
                            <p class="mt-1 text-[12.5px] font-semibold text-[#010d23]/75">Tiempo de respuesta a incidencias.</p>
                        </div>
                        <a href="<?= url('/proyectos/erp-sch-medicos') ?>" class="grid size-11 shrink-0 place-items-center rounded-full bg-[#010d23] text-white transition-transform hover:scale-105" aria-label="Ver caso SCH Médicos"><span class="lg:hidden">Ver caso</span>↗</a>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0b1938] p-4 text-white">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-semibold text-[#9ec5ff]">Módulos</span>
                            <span class="font-mono text-emerald-300">● 6/6 activos</span>
                        </div>
                        <div class="mt-2.5 flex flex-wrap gap-1.5 text-[11px]">
                            <span class="rounded-lg bg-white/10 px-2.5 py-1">Instalación</span>
                            <span class="rounded-lg bg-white/10 px-2.5 py-1">Certificación</span>
                            <span class="rounded-lg bg-white/10 px-2.5 py-1">Equipos</span>
                            <span class="rounded-lg bg-[#0056fb]/40 border border-[#5b9bff]/40 px-2.5 py-1 font-semibold">Mantenimiento</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SCENE 2: Kyros Talent -->
            <div role="tabpanel" id="scene-1" aria-labelledby="tab-1" data-reel-scene hidden class="grid gap-3.5 text-left lg:grid-cols-12">
                <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-gradient-to-br from-[#161542] via-[#0c1230] to-[#050b1e] p-5 text-white lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-[10.5px] uppercase tracking-[0.14em] text-indigo-300">Recursos humanos · Ejemplo</span>
                            <h3 class="mt-1 text-[20px] font-bold tracking-[-0.02em] sm:text-[23px]">Turnos, registro biométrico y nómina</h3>
                        </div>
                        <span class="rounded-full bg-indigo-500 px-3 py-1 text-[11px] font-bold text-white">1,248 agentes</span>
                    </div>

                    <div class="my-4 grid grid-cols-7 items-end gap-2 rounded-xl border border-white/10 bg-black/30 p-4 h-[112px]">
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[45%] rounded-t bg-indigo-400/35"></span><span class="text-[9px] text-white/45">Lun</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[64%] rounded-t bg-indigo-400/55"></span><span class="text-[9px] text-white/45">Mar</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[78%] rounded-t bg-[#0056fb]/75"></span><span class="text-[9px] text-white/45">Mié</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[88%] rounded-t bg-[#0056fb]"></span><span class="text-[9px] text-white/45">Jue</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[96%] rounded-t bg-gradient-to-t from-[#0056fb] to-[#38bdf8]"></span><span class="text-[9px] text-white/45">Vie</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[72%] rounded-t bg-indigo-400/65"></span><span class="text-[9px] text-white/45">Sáb</span></div>
                        <div class="flex flex-col items-center gap-1 h-full justify-end"><span class="w-full h-[58%] rounded-t bg-emerald-400/75"></span><span class="text-[9px] text-white/45">Dom</span></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5 text-[11.5px]">
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Cierre Quincenal</span><strong class="text-emerald-300">3.2 minutos</strong></div>
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Exactitud TSS/ISR</span><strong class="text-white">100% Auto</strong></div>
                        <div class="rounded-xl bg-white/[0.06] px-3 py-2"><span class="block text-[10px] text-white/50">Campañas QA</span><strong class="text-indigo-300">18 en vivo</strong></div>
                    </div>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    <div class="flex items-center justify-between rounded-2xl bg-[#ffd400] p-4 text-[#010d23]">
                        <div>
                            <span class="rounded-full bg-[#010d23]/12 px-2.5 py-0.5 text-[10px] font-extrabold">AUTOMATIZACIÓN ERP</span>
                            <div class="mt-2 text-[38px] font-black leading-none tracking-[-0.04em]">99.94%</div>
                            <p class="mt-1 text-[12.5px] font-bold text-[#010d23]/80">Disponibilidad del sistema de nómina.</p>
                        </div>
                        <a href="<?= url('/productos/talent') ?>" class="grid size-11 shrink-0 place-items-center rounded-full bg-[#010d23] text-white transition-transform hover:scale-105" aria-label="Ver Kyros Talent"><span class="lg:hidden">Ver producto</span>↗</a>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0d1532] p-4 text-white">
                        <span class="text-[11px] font-semibold text-indigo-300">Auditoría &amp; KPIs por Supervisor</span>
                        <p class="mt-1 text-[12.5px] text-white/70">Eliminación total de hojas manuales de asistencia, horas extra nocturnas y bonos por desempeño.</p>
                    </div>
                </div>
            </div>

            <!-- SCENE 3: KyDesk CyberSOC & 24/7 Helpdesk -->
            <div role="tabpanel" id="scene-2" aria-labelledby="tab-2" data-reel-scene hidden class="grid gap-3.5 text-left lg:grid-cols-12">
                <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-gradient-to-br from-[#092038] via-[#061428] to-[#030a18] p-5 text-white lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-[10.5px] uppercase tracking-[0.14em] text-amber-300">KyDesk SOC · Ciberseguridad &amp; Mesa SLA</span>
                            <h3 class="mt-1 text-[20px] font-bold tracking-[-0.02em] sm:text-[23px]">Monitoreo y respuesta a incidentes</h3>
                        </div>
                        <span class="rounded-full bg-emerald-500/20 border border-emerald-400/40 px-3 py-1 text-[11px] font-bold text-emerald-300">0 Brechas</span>
                    </div>

                    <div class="my-4 grid grid-cols-3 gap-3 rounded-xl border border-white/10 bg-black/30 p-3.5">
                        <div class="rounded-lg bg-white/[0.05] p-3">
                            <span class="text-[10px] text-white/50">Riesgos críticos</span>
                            <div class="mt-1 text-[26px] font-black text-emerald-400">0</div>
                        </div>
                        <div class="rounded-lg bg-white/[0.05] p-3">
                            <span class="text-[10px] text-white/50">Respuesta</span>
                            <div class="mt-1 text-[26px] font-black text-white">&lt;15m</div>
                        </div>
                        <div class="rounded-lg bg-white/[0.05] p-3">
                            <span class="text-[10px] text-white/50">Respaldos</span>
                            <div class="mt-1 text-[26px] font-black text-[#7fb0ff]">3-2-1</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11.5px] text-white/75">
                        <span>Pentesting Web/API · Firewalls Fortinet · Monitoreo 24/7</span>
                        <a href="<?= url('/services/cybersecurity') ?>" class="font-semibold text-[#8cb8ff] hover:underline">Explorar Ciberseguridad →</a>
                    </div>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    <div class="flex items-center justify-between rounded-2xl bg-gradient-to-br from-[#0056fb] to-[#0037a8] p-4 text-white">
                        <div>
                            <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold">CONTINUIDAD 24/7</span>
                            <div class="mt-2 text-[38px] font-black leading-none tracking-[-0.04em]">98.4%</div>
                            <p class="mt-1 text-[12.5px] text-white/85">Tickets resueltos en primer nivel vía KyDesk &amp; On-Site RD.</p>
                        </div>
                        <a href="<?= url('/services/technical-support') ?>" class="grid size-11 shrink-0 place-items-center rounded-full bg-white text-[#010d23] transition-transform hover:scale-105" aria-label="Soporte técnico 24/7"><span class="lg:hidden">Ver soporte</span>↗</a>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0a162f] p-4 text-white">
                        <span class="text-[11px] font-semibold text-emerald-300">Estándares Auditables</span>
                        <p class="mt-1 text-[12.5px] text-white/70">Controles alineados a OWASP Top 10, ISO/IEC 27001 y segmentación Zero-Trust entre sucursales.</p>
                    </div>
                </div>
            </div>

            <!-- SCENE 4: Tafer FinTech Core -->
            <div role="tabpanel" id="scene-3" aria-labelledby="tab-3" data-reel-scene hidden class="grid gap-3.5 text-left lg:grid-cols-12">
                <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-gradient-to-br from-[#062422] via-[#051821] to-[#030d18] p-5 text-white lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-[10.5px] uppercase tracking-[0.14em] text-emerald-300">Gestión de crédito · Ejemplo</span>
                            <h3 class="mt-1 text-[20px] font-bold tracking-[-0.02em] sm:text-[23px]">Solicitudes de crédito y amortización</h3>
                        </div>
                        <span class="rounded-full bg-[#52e575] px-3 py-1 text-[11px] font-extrabold text-[#041b0a]">100% Digital</span>
                    </div>

                    <div class="my-4 grid grid-cols-2 gap-3 rounded-xl border border-emerald-400/15 bg-black/30 p-3.5 sm:grid-cols-3">
                        <div>
                            <span class="text-[10px] text-white/50">Cartera Gestionada</span>
                            <div class="mt-1 text-[21px] font-extrabold text-white">RD$ 184M+</div>
                        </div>
                        <div>
                            <span class="text-[10px] text-white/50">Aprobación KYC</span>
                            <div class="mt-1 text-[21px] font-extrabold text-emerald-300">&lt; 4 min</div>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <span class="text-[10px] text-white/50">Cálculo de Mora</span>
                            <div class="mt-1 text-[21px] font-extrabold text-[#8cb8ff]">Tiempo Real</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-[11.5px] text-white/75">
                        <span> Estados de cuenta automáticos · Portal de clientes · Auditoría</span>
                        <a href="<?= url('/proyectos/tafer-business-group-website') ?>" class="font-semibold text-emerald-300 hover:underline">Ver caso Tafer →</a>
                    </div>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    <div class="flex items-center justify-between rounded-2xl bg-[#52e575] p-4 text-[#041b0a]">
                        <div>
                            <span class="rounded-full bg-[#041b0a]/12 px-2.5 py-0.5 text-[10px] font-extrabold">CRECIMIENTO FINTECH</span>
                            <div class="mt-2 text-[38px] font-black leading-none tracking-[-0.04em]">+34.8%</div>
                            <p class="mt-1 text-[12.5px] font-bold text-[#041b0a]/80">Agilidad en colocación crediticia con trazabilidad total.</p>
                        </div>
                        <a href="<?= url('/proyectos/tafer-business-group-website') ?>" class="grid size-11 shrink-0 place-items-center rounded-full bg-[#041b0a] text-white transition-transform hover:scale-105" aria-label="Ver caso Tafer"><span class="lg:hidden">Ver caso</span>↗</a>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-white/10 bg-[#081b22] p-4 text-white">
                        <span class="text-[11px] font-semibold text-emerald-300">Seguridad Transaccional</span>
                        <p class="mt-1 text-[12.5px] text-white/70">Cifrado extremo a extremo, bitácoras inmutables por operación y conciliación contable diaria.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php partial('service-explorer'); ?>

<?php partial('regional-impact'); ?>

<?php if ($projects) partial('case-gallery', ['items' => $projects]); ?>

<?php partial('products-showcase'); ?>

<section class="craft" data-nav-theme="light">
    <div class="ky-wrap">
        <div class="craft-intro">
            <h2 class="ky-title" data-reveal>Así trabajamos<br><em>con tu equipo.</em></h2>
            <p>En la primera llamada revisamos tus procesos y prioridades. En 48 horas recibes una propuesta con alcance, plazos y presupuesto.</p>
            <a class="ky-link" href="<?= url('/hablemos') ?>">Solicitar una propuesta <?= icon('arrow-up-right','size-5') ?></a>
        </div>
        <div class="craft-list">
            <?php foreach ($pinnedFeatures as $index => $feature): ?>
                <details name="principios" <?= !$index ? 'open' : '' ?>>
                    <summary><?= e($feature['title']) ?><span aria-hidden="true"></span></summary>
                    <p><?= e($feature['desc']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section data-nav-theme="dark" class="methods relative overflow-clip bg-[#010d23] text-white" aria-label="Estándares y metodología">
    <div class="relative mx-auto max-w-[1240px] px-5 pt-20 text-center md:pt-28">
        <h2 class="ky-title" data-reveal>
            Estándares de <span class="text-display-accent text-[#c5dfff]">ingeniería</span>
        </h2>
        <dl class="mt-12 grid gap-8 border-y border-white/20 py-10 sm:grid-cols-2 lg:grid-cols-4 lg:divide-x lg:divide-white/20 lg:gap-0">
            <?php foreach ([
                'OWASP Top 10' => 'Seguridad de aplicaciones',
                'ISO/IEC 27001' => 'Gestión de la información',
                'TIA/EIA 568-C' => 'Cableado de redes',
                'SLA 24/7' => 'Soporte técnico con KyDesk',
            ] as $standard => $use): ?>
                <div class="px-3">
                    <dt class="text-2xl font-semibold tracking-tight"><?= e($standard) ?></dt>
                    <dd class="mt-2 text-sm text-[#bfcee8]"><?= e($use) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>

    <!-- Part B: Sticky 260vh Pinned Horizontal Glass Ribbon + 3D Cobalt-Glass Icons + Morphing White-Fill 9-Ring Radar KYROS Coin (Exact BLOCK 8 Choreography!) -->
    <div data-recog-pin class="relative lg:h-[260vh]">
        <div class="radar-stage relative flex flex-col justify-center overflow-hidden pb-44 pt-20 md:pb-52 md:pt-24 lg:sticky lg:top-0 lg:h-screen lg:pt-6 lg:pb-[min(170px,19vh)]">
            <!-- Bottom Cobalt Horizon + bg-card-bottom.svg Marquee -->
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-0 h-[min(520px,50vh)]"
                 style="background: radial-gradient(75% 65% at 50% 100%, rgba(0, 86, 251, 0.88) 0%, rgba(0, 86, 251, 0.42) 35%, rgba(0, 86, 251, 0.1) 60%, transparent 78%);"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 -bottom-24 z-[1] h-[min(520px,50vh)] overflow-hidden opacity-25">
                <div class="recog-marquee recog-marquee--rtl flex h-full w-max">
                    <img alt="" class="h-full w-auto max-w-none shrink-0 select-none" draggable="false" src="<?= asset('img/tw/bg-card-bottom.svg') ?>">
                    <img alt="" class="h-full w-auto max-w-none shrink-0 select-none" draggable="false" src="<?= asset('img/tw/bg-card-bottom.svg') ?>">
                </div>
            </div>

            <!-- Header + Start a Project CTA -->
            <div class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-col items-start justify-between gap-6 px-4 md:gap-8 md:px-6 lg:flex-row lg:items-end lg:gap-12 lg:px-[100px]">
                <div class="max-w-[790px]">
                    <h2>
                        <span class="block text-[clamp(24px,3.1vw,42px)] font-medium leading-[1.26] tracking-[-0.02em]">
                            <?= tw_words('Cómo usamos la IA') ?>
                        </span>
                        <span class="text-display-accent text-[clamp(28px,3.5vw,48px)] leading-[1.1] tracking-[-0.03em]">
                            <?= tw_words('en nuestros proyectos', 120) ?>
                        </span>
                    </h2>
                    <p class="mt-3.5 max-w-[700px] text-[15px] leading-[1.55] text-white/70 sm:text-[17px]">
                        El criterio humano lidera cada decisión de arquitectura, seguridad y negocio. La inteligencia artificial acelera el diagnóstico, las pruebas automatizadas y la detección temprana de riesgos.
                    </p>
                </div>
                <div class="shrink-0">
                    <?= tw_btn('Iniciar proyecto', url('/hablemos'), 'blue', 'phone') ?>
                </div>
            </div>

            <!-- Horizontal Scroll-Driven Ribbon of 6 Glass Cards with Layered 3D Cobalt-Glass Icons -->
            <div class="no-scrollbar relative z-10 mt-9 snap-x snap-mandatory overflow-x-auto overscroll-x-contain py-3 md:mt-12 lg:snap-none lg:overflow-x-visible">
                <div data-recog-track class="flex w-max gap-4 px-4 will-change-transform md:gap-7 md:px-6 lg:px-[100px]">
                    <?php
                    $aiPillars = [
                        ['ai-magic.svg',             '01', 'Diagnóstico asistido por IA', 'Analizamos flujos, cuellos de botella y superficie de ataque para tomar decisiones técnicas con mayor velocidad.'],
                        ['ai-brain-01.svg',          '02', 'Diseño con usuarios', 'Cada interfaz y flujo operativo está diseñado por especialistas que entienden la adopción real en tu equipo.'],
                        ['3d-scale.svg',             '03', 'Escalabilidad', 'Conectamos cada decisión de ingeniería con tus metas comerciales para crecer sin reescribir sistemas.'],
                        ['analytics-01.svg',         '04', 'Análisis de datos', 'Telemetría, métricas de rendimiento y auditorías guían cada mejora sobre evidencia verificable.'],
                        ['add-team.svg',             '05', 'Trabajo en equipo', 'Trabajamos integrados con tu gerencia y equipo IT, eliminando fricción entre diseño, código y operación.'],
                        ['ai-background-eraser.svg', '06', 'Control de calidad', 'Ningún código llega a producción sin revisión humana experta, pruebas de seguridad y respaldo documentado.'],
                    ];
                    foreach ($aiPillars as [$svgFile, $pNum, $pTitle, $pDesc]):
                    ?>
                        <article data-spotlight data-tilt-card class="glass-card relative flex min-h-[278px] w-[min(294px,80vw)] shrink-0 snap-start flex-col justify-between overflow-hidden p-6 backdrop-blur-[25px] transition-transform duration-300 md:h-[304px] md:w-[298px] md:p-7">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-white/[0.02] via-transparent to-white/[0.12]"></div>
                            <div class="relative z-[1] flex items-center justify-between">
                                <span class="tw-3d-icon">
                                    <img alt="" loading="lazy" width="26" height="26" decoding="async" class="size-[26px] drop-shadow-[0_2px_8px_rgba(140,195,255,0.65)]" src="<?= asset('img/tw/' . $svgFile) ?>">
                                </span>
                                <span class="font-mono text-[11.5px] font-bold tracking-widest text-[#8cb8ff]/60"><?= e($pNum) ?></span>
                            </div>
                            <div class="relative z-[1] mt-6 flex flex-col gap-2">
                                <h3 class="text-[20px] font-bold leading-[1.28] tracking-[-0.01em] text-white md:text-[21.5px]"><?= e($pTitle) ?></h3>
                                <p class="text-[14.5px] leading-[1.55] text-white/72 sm:text-[15.5px]"><?= e($pDesc) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Marca oficial con ondas concéntricas -->
            <div aria-hidden="true" class="pointer-events-none absolute bottom-0 left-1/2 z-[4] flex -translate-x-1/2 -translate-y-[8%] items-center justify-center lg:z-20">
                <div data-coin class="relative size-[min(156px,25vw,18vh)] will-change-transform">
                    <div class="absolute left-1/2 top-1/2 z-0 size-full -translate-x-1/2 -translate-y-1/2">
                        <?php for ($w = 0; $w < 9; $w++): ?>
                            <span class="radar-wave border border-[#bed7ff]/50" style="animation-delay: <?= number_format(-$w * .89, 2) ?>s;"></span>
                        <?php endfor; ?>
                    </div>
                    <div class="absolute inset-0 z-[1] rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/25 shadow-[0_0_60px_rgba(0,86,251,0.65)]"></div>
                    <div data-coin-fill class="absolute inset-0 z-[1] rounded-full bg-white shadow-[0_0_70px_rgba(255,255,255,0.65)] transition-transform duration-150" style="transform: scale(0);"></div>
                    <span data-coin-mark style="mask-image: url('<?= asset('img/logo.png') ?>')"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dark Glass FAQ Accordion (#faq) -->
    <div id="faq" class="relative z-10 border-t border-white/10 bg-[#010d23] px-4 py-20 md:px-6 md:py-24 lg:px-[80px] xl:px-[100px]">
        <div class="mx-auto grid max-w-[1240px] gap-10 lg:grid-cols-[380px_minmax(0,1fr)] lg:gap-16">
            <div>
                <span class="inline-flex items-center gap-2.5 rounded-[71px] px-3.5 py-[7px] text-[14px] font-medium text-white">
                    <img alt="" width="14" height="14" class="size-[14px]" src="<?= asset('img/tw/badge-star-light.svg') ?>">
                    <span>Preguntas frecuentes</span>
                </span>
                <h2 class="ky-title mt-3 text-[clamp(28px,3.4vw,44px)] font-medium leading-[1.15] tracking-[-0.02em]">
                    Antes de iniciar<br><em>tu proyecto.</em>
                </h2>
                <a class="ky-link mt-7" href="https://wa.me/<?= kyros_phone_digits() ?>" rel="noopener noreferrer" target="_blank"><?= icon('whatsapp','size-5') ?> Consultar por WhatsApp</a>
            </div>

            <div class="space-y-3">
                <?php foreach ($homeFaqsList as $fIdx => [$q, $a]): ?>
                    <div data-faq class="glass-card overflow-hidden px-6 py-5 <?= $fIdx === 0 ? 'is-open' : '' ?>">
                        <button type="button" data-faq-btn aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>" class="flex w-full items-center justify-between gap-4 text-left">
                            <span class="text-[17px] font-semibold leading-snug text-white sm:text-[18px]"><?= e($q) ?></span>
                            <span data-faq-icon class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-white transition-transform duration-300">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </span>
                        </button>
                        <div data-faq-body>
                            <p class="pt-3.5 text-[15px] leading-[1.65] text-white/70"><?= e($a) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
