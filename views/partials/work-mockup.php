<?php
/**
 * Bespoke multi-layered UI device mockups for KYROS selected work cards (/ and /proyectos)
 * and project detail showcases (/proyectos/{slug}).
 *
 * Expects $mockupProject (array with slug, title, year, theme, client).
 */
$slug  = $mockupProject['slug'] ?? '';
$theme = $mockupProject['theme'] ?? '';
if (!$theme) {
    if (str_contains($slug, 'colinas') || str_contains($slug, 'salud')) {
        $theme = 'his';
    } elseif (str_contains($slug, 'evallish') || str_contains($slug, 'bpo')) {
        $theme = 'bpo';
    } elseif (str_contains($slug, 'tafer') || str_contains($slug, 'fin')) {
        $theme = 'fintech';
    } else {
        $theme = 'corp';
    }
}
?>

<?php if ($theme === 'his'): ?>
    <!-- HOSPITAL LAS COLINAS — Multi-device Clinical HIS Command UI -->
    <div class="work-card-img relative mx-auto w-full select-none">
        <div class="relative overflow-hidden rounded-t-[20px] border border-white/15 bg-[#041129] p-4 pb-5 text-white shadow-[0_-18px_50px_-12px_rgba(1,13,35,0.32)]">
            <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-[#ff5f57]"></span>
                    <span class="size-2 rounded-full bg-[#febc2e]"></span>
                    <span class="size-2 rounded-full bg-[#28c840]"></span>
                    <span class="ml-1.5 font-mono text-[10px] text-white/60">his.lascolinas.med · Admisiones &amp; ARS</span>
                </div>
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-400/15 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">
                    <span class="size-1.5 rounded-full bg-emerald-400 animate-pulse"></span> HIS Activo 24/7
                </span>
            </div>

            <div class="mt-3.5 grid grid-cols-12 gap-2.5">
                <!-- Left Vitals & Triage -->
                <div class="col-span-7 rounded-xl border border-white/10 bg-white/[0.05] p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.08em] text-[#8cb8ff]">Flujo Clínico en Vivo</span>
                        <span class="rounded bg-[#0056fb]/30 px-1.5 py-0.5 font-mono text-[9.5px] font-bold text-[#9ec5ff]">−40% Espera</span>
                    </div>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-[22px] font-extrabold leading-none tracking-tight text-white">318</span>
                        <span class="text-[10.5px] text-emerald-300 font-semibold">admisiones hoy · 99.4% ARS auto</span>
                    </div>
                    <!-- Spline Telemetry SVG -->
                    <svg viewBox="0 0 220 52" class="mt-2.5 h-11 w-full overflow-visible">
                        <defs>
                            <linearGradient id="hisArea" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#0056fb" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,40 C28,36 44,18 72,22 C100,26 118,8 148,14 C174,19 194,6 220,9 L220,50 L0,50 Z" fill="url(#hisArea)"/>
                        <path d="M0,40 C28,36 44,18 72,22 C100,26 118,8 148,14 C174,19 194,6 220,9" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="148" cy="14" r="3.5" fill="#ffffff" stroke="#0056fb" stroke-width="2"/>
                        <circle cx="220" cy="9" r="3.5" fill="#34d399"/>
                    </svg>
                </div>

                <!-- Right Floating Tablet Medical Card -->
                <div class="col-span-5 flex flex-col justify-between rounded-xl bg-gradient-to-br from-[#0056fb] to-[#0a369d] p-3 shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md bg-white/15 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white">Récord EHR</span>
                        <span class="font-mono text-[9.5px] text-white/80">RBAC</span>
                    </div>
                    <div class="my-2 space-y-1.5">
                        <div class="flex items-center justify-between rounded-lg bg-white/12 px-2 py-1 text-[10px]">
                            <span class="truncate font-medium text-white">Urgencias · Box 04</span>
                            <span class="font-bold text-emerald-200">OK</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-white/12 px-2 py-1 text-[10px]">
                            <span class="truncate font-medium text-white">Validador ARS</span>
                            <span class="font-bold text-amber-200">0.4s</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-white/15 pt-1.5 text-[9.5px] text-white/85">
                        <span>HL7 / Trazabilidad</span>
                        <span class="font-bold">Ver caso ↗</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($theme === 'bpo'): ?>
    <!-- EVALLISH BPO — Workforce, Biometric Attendance & Automated Payroll Suite -->
    <div class="work-card-img relative mx-auto w-full select-none">
        <div class="relative overflow-hidden rounded-t-[20px] border border-white/15 bg-[#090d24] p-4 pb-5 text-white shadow-[0_-18px_50px_-12px_rgba(1,13,35,0.32)]">
            <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-[#ff5f57]"></span>
                    <span class="size-2 rounded-full bg-[#febc2e]"></span>
                    <span class="size-2 rounded-full bg-[#28c840]"></span>
                    <span class="ml-1.5 font-mono text-[10px] text-white/60">suite.evallishbpo.com · Nómina &amp; QA</span>
                </div>
                <span class="rounded-full bg-indigo-500/20 px-2.5 py-0.5 text-[10px] font-semibold text-indigo-200">99.94% SLA</span>
            </div>

            <div class="mt-3.5 grid grid-cols-12 gap-2.5">
                <div class="col-span-7 rounded-xl border border-white/10 bg-white/[0.05] p-3">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="font-semibold uppercase tracking-[0.08em] text-indigo-300">Agentes en Turno</span>
                        <span class="font-mono text-emerald-300">+18 campañas</span>
                    </div>
                    <div class="mt-1 flex items-baseline justify-between">
                        <span class="text-[22px] font-extrabold leading-none text-white">1,248</span>
                        <span class="rounded bg-emerald-400/15 px-1.5 py-0.5 text-[9.5px] font-bold text-emerald-300">Nómina 0 errores</span>
                    </div>
                    <!-- Multi-bar Campaign QA Histogram -->
                    <div class="mt-3 flex h-10 items-end gap-1.5">
                        <span class="h-[46%] flex-1 rounded-t bg-white/15"></span>
                        <span class="h-[64%] flex-1 rounded-t bg-indigo-400/45"></span>
                        <span class="h-[78%] flex-1 rounded-t bg-indigo-400/70"></span>
                        <span class="h-[68%] flex-1 rounded-t bg-[#0056fb]/75"></span>
                        <span class="h-[92%] flex-1 rounded-t bg-[#0056fb]"></span>
                        <span class="h-[100%] flex-1 rounded-t bg-gradient-to-t from-[#0056fb] to-[#60a5fa]"></span>
                        <span class="h-[86%] flex-1 rounded-t bg-indigo-300"></span>
                    </div>
                </div>

                <div class="col-span-5 flex flex-col justify-between rounded-xl border border-amber-300/25 bg-gradient-to-br from-[#fbbf24] to-[#f59e0b] p-3 text-[#010d23] shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="rounded bg-[#010d23]/12 px-1.5 py-0.5 text-[9px] font-extrabold uppercase">Corte Quincenal</span>
                        <span class="font-mono text-[9.5px] font-bold">AUTO</span>
                    </div>
                    <div class="my-1.5">
                        <div class="text-[10px] font-semibold text-[#010d23]/75">Tiempo de procesamiento</div>
                        <div class="text-[20px] font-black leading-tight tracking-tight">3.2 min</div>
                        <div class="text-[9.5px] font-medium text-[#010d23]/75">Antes: 2.5 días manuales</div>
                    </div>
                    <div class="flex items-center justify-between border-t border-[#010d23]/15 pt-1.5 text-[9.5px] font-bold">
                        <span>TSS · ISR · Bonos</span>
                        <span>Ver caso ↗</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($theme === 'fintech'): ?>
    <!-- TAFER BUSINESS GROUP — FinTech Loan Origination & Portfolio Core -->
    <div class="work-card-img relative mx-auto w-full select-none">
        <div class="relative overflow-hidden rounded-t-[20px] border border-white/15 bg-[#04191e] p-4 pb-5 text-white shadow-[0_-18px_50px_-12px_rgba(1,13,35,0.32)]">
            <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-[#ff5f57]"></span>
                    <span class="size-2 rounded-full bg-[#febc2e]"></span>
                    <span class="size-2 rounded-full bg-[#28c840]"></span>
                    <span class="ml-1.5 font-mono text-[10px] text-white/60">core.tafergroup.do · Crédito &amp; Cobros</span>
                </div>
                <span class="rounded-full bg-emerald-400/20 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">OWASP Blindado</span>
            </div>

            <div class="mt-3.5 grid grid-cols-12 gap-2.5">
                <div class="col-span-7 rounded-xl border border-emerald-300/15 bg-gradient-to-br from-emerald-500/15 to-white/[0.03] p-3">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="font-semibold uppercase tracking-[0.08em] text-emerald-300">Cartera Activa Digital</span>
                        <span class="font-mono text-emerald-200">+34.8% YoY</span>
                    </div>
                    <div class="mt-1 text-[20px] font-extrabold leading-none tracking-tight text-white">RD$ 184.6M</div>
                    <div class="mt-3 space-y-1.5">
                        <div class="flex items-center justify-between rounded-lg bg-white/[0.07] px-2.5 py-1.5 text-[10px]">
                            <span class="text-white/80">Amortización &amp; Cuotas</span>
                            <span class="font-mono font-bold text-emerald-300">100% En Línea</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-white/[0.07] px-2.5 py-1.5 text-[10px]">
                            <span class="text-white/80">Originación KYC</span>
                            <span class="font-mono font-bold text-[#7fb0ff]">&lt; 4 min</span>
                        </div>
                    </div>
                </div>

                <div class="col-span-5 flex flex-col justify-between rounded-xl border border-white/12 bg-[#072630] p-3">
                    <div class="flex items-center justify-between text-[9.5px]">
                        <span class="font-semibold text-white/70">Mora Controlada</span>
                        <span class="rounded bg-emerald-400/20 px-1.5 py-0.5 font-mono font-bold text-emerald-300">1.8%</span>
                    </div>
                    <!-- Circular Ring Gauge -->
                    <div class="my-1.5 flex items-center gap-2.5">
                        <svg viewBox="0 0 44 44" class="size-11 shrink-0 -rotate-90">
                            <circle cx="22" cy="22" r="17" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="4.5"/>
                            <circle cx="22" cy="22" r="17" fill="none" stroke="#34d399" stroke-width="4.5" stroke-dasharray="107" stroke-dashoffset="14" stroke-linecap="round"/>
                        </svg>
                        <div>
                            <div class="text-[15px] font-extrabold leading-none text-white">88%</div>
                            <div class="mt-0.5 text-[9.5px] leading-tight text-white/65">Recaudo automático</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-white/10 pt-1.5 text-[9.5px] text-emerald-300 font-semibold">
                        <span>Portal Cliente</span>
                        <span>Ver caso ↗</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- M&M MONTAS — Multi-Account Financial Treasury & Executive BI -->
    <div class="work-card-img relative mx-auto w-full select-none">
        <div class="relative overflow-hidden rounded-t-[20px] border border-white/15 bg-[#061226] p-4 pb-5 text-white shadow-[0_-18px_50px_-12px_rgba(1,13,35,0.32)]">
            <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-[#ff5f57]"></span>
                    <span class="size-2 rounded-full bg-[#febc2e]"></span>
                    <span class="size-2 rounded-full bg-[#28c840]"></span>
                    <span class="ml-1.5 font-mono text-[10px] text-white/60">erp.mmmontas.com · Tesorería &amp; BI</span>
                </div>
                <span class="rounded-full bg-sky-400/20 px-2.5 py-0.5 text-[10px] font-semibold text-sky-200">Multi-Cuenta</span>
            </div>

            <div class="mt-3.5 grid grid-cols-12 gap-2.5">
                <div class="col-span-7 rounded-xl border border-white/10 bg-white/[0.05] p-3">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="font-semibold uppercase tracking-[0.08em] text-sky-300">Consolidación Contable</span>
                        <span class="font-mono text-emerald-300">Tiempo Real</span>
                    </div>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-[21px] font-extrabold leading-none text-white">14 Cuentas</span>
                        <span class="text-[10px] text-white/60">conciliadas al día</span>
                    </div>
                    <svg viewBox="0 0 220 48" class="mt-2.5 h-10 w-full">
                        <path d="M0,38 L36,30 L74,33 L112,18 L150,21 L186,9 L220,12" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M0,43 L36,39 L74,37 L112,31 L150,28 L186,23 L220,19" fill="none" stroke="#a78bfa" stroke-width="1.6" stroke-dasharray="3 3"/>
                        <circle cx="186" cy="9" r="3.5" fill="#60a5fa"/>
                    </svg>
                </div>

                <div class="col-span-5 flex flex-col justify-between rounded-xl bg-gradient-to-br from-[#1e293b] to-[#0f172a] border border-white/12 p-3">
                    <span class="text-[9.5px] font-semibold uppercase tracking-wider text-sky-300">Flujos Aprobados</span>
                    <div class="my-1.5 space-y-1.5">
                        <div class="flex items-center justify-between rounded bg-white/[0.06] px-2 py-1 text-[9.5px]">
                            <span class="text-white/80">Presupuesto Q4</span>
                            <span class="font-bold text-emerald-300">✓ Firmado</span>
                        </div>
                        <div class="flex items-center justify-between rounded bg-white/[0.06] px-2 py-1 text-[9.5px]">
                            <span class="text-white/80">Auditoría PDF/XLS</span>
                            <span class="font-bold text-sky-300">1-Click</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-white/10 pt-1.5 text-[9.5px] font-semibold text-sky-300">
                        <span>Trazabilidad 100%</span>
                        <span>Ver caso ↗</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
