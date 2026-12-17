<?php
require_once base_path('views/partials/icons.php');
$p = $project;
$host = parse_url($p['external_url'] ?? '', PHP_URL_HOST) ?: '';
$host = preg_replace('/^www\./i', '', $host);
$theme = $p['color_theme'] ?? 'dark';

// Siguiente caso, en el mismo orden que /proyectos.
$allProjects = array_values(Project::published());
$slugs = array_column($allProjects, 'slug');
$pos = array_search($p['slug'], $slugs, true);
$next = ($pos !== false && count($allProjects) > 1) ? $allProjects[($pos + 1) % count($allProjects)] : null;
?>

<!-- PROJECT SINGLE MIDNIGHT HERO -->
<section data-nav-theme="dark" class="tw-page-hero tw-page-hero--rise">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1160px] px-4 md:px-6">
        <a href="<?= url('/proyectos') ?>" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.05] px-4 py-1.5 text-[13px] font-medium text-[#d7e5ff] transition-colors hover:bg-white/10 hover:text-white">
            <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
            <span>Todos los proyectos</span>
        </a>

        <h1 class="mt-6 max-w-[880px] text-balance text-[clamp(32px,4.8vw,60px)] font-semibold leading-[1.08] tracking-[-0.025em] uppercase text-white">
            <?= e($p['title']) ?>
        </h1>
        <?php if (!empty($p['description'])): ?>
            <p class="mt-4 max-w-[720px] text-[17px] leading-[1.6] text-[#d3d5dd] sm:text-[18px]">
                <?= e($p['description']) ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<article data-nav-theme="light" class="ky-surface-light case-rise">
    <div class="ky-wrap">
        <div class="case-detail-grid">
            <div class="min-w-0">
                <div class="case-photo mb-10" data-theme="<?= e($theme) ?>">
                    <div class="case-bar" aria-hidden="true">
                        <span class="case-dots"><i></i><i></i><i></i></span>
                        <span class="case-address"></span>
                        <span class="case-host"><?= e($host ?: 'kyrosrd.com') ?></span>
                        <?php if (!empty($p['year'])): ?><span><?= e((string) $p['year']) ?></span><?php endif; ?>
                    </div>
                    <img src="<?= e(project_cover($p)) ?>" alt="<?= e('Captura del sitio de ' . $p['title']) ?>" width="1900" height="905" fetchpriority="high" decoding="async">
                </div>

                <?php if (!empty($p['content'])): ?>
                    <div class="prose-kyros max-w-[68ch]"><?= $p['content'] ?></div>
                <?php endif; ?>
            </div>

            <aside class="case-spec-panel" aria-label="Ficha técnica del proyecto">
                <h2 class="text-[19px] font-semibold tracking-[-0.02em] text-white mb-5">Ficha del proyecto</h2>

                <dl class="case-spec-list">
                    <?php if (!empty($p['client'])): ?>
                        <div class="case-spec-item">
                            <dt class="case-spec-term">Cliente</dt>
                            <dd class="case-spec-val"><?= e($p['client']) ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($p['year'])): ?>
                        <div class="case-spec-item">
                            <dt class="case-spec-term">Año de entrega</dt>
                            <dd class="case-spec-val"><?= e((string) $p['year']) ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($p['metric'])): ?>
                        <div class="case-spec-item">
                            <dt class="case-spec-term">Impacto verificado</dt>
                            <dd class="case-spec-val case-spec-val--accent"><?= e($p['metric']) ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($p['tags'])): ?>
                        <div class="case-spec-item">
                            <dt class="case-spec-term mb-2.5">Disciplinas aplicadas</dt>
                            <dd class="flex flex-wrap gap-1.5">
                                <?php foreach (array_map('trim', explode(',', $p['tags'])) as $tag): if ($tag): ?>
                                    <span class="rounded-full border border-[#8fbaff]/30 bg-[#0d2b63]/75 px-3 py-1 text-[12px] font-semibold text-[#dceaff]"><?= e($tag) ?></span>
                                <?php endif; endforeach; ?>
                            </dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <div class="mt-6 space-y-3 border-t border-white/15 pt-5">
                    <?php if (!empty($p['external_url'])): ?>
                        <?= tw_btn('Visitar sitio', $p['external_url'], 'blue', 'arrow', 'w-full', 'target="_blank" rel="noopener noreferrer"') ?>
                    <?php endif; ?>
                    <a href="<?= url('/hablemos#form') ?>" class="contact-rail__brief-link w-full justify-center">
                        <span>Solicitar un proyecto similar</span>
                        <?= icon('arrow-up-right', 'size-4') ?>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</article>

<?php if ($next):
    $nextHost = preg_replace('/^www\./i', '', parse_url($next['external_url'] ?? '', PHP_URL_HOST) ?: '');
?>
<section data-nav-theme="light" class="ky-surface-tint case-next-wrap" aria-label="Siguiente proyecto">
    <div class="ky-wrap">
        <a class="case-next group" href="<?= e(url('/proyectos/' . $next['slug'])) ?>">
            <div class="case-next__text">
                <span class="case-next__label">Siguiente proyecto <?= icon('arrow-right', 'size-4') ?></span>
                <h2 class="case-next__title"><?= e($next['title']) ?></h2>
                <?php if (!empty($next['description'])): ?>
                    <p class="case-next__desc"><?= e($next['description']) ?></p>
                <?php endif; ?>
            </div>
            <div class="case-photo case-next__photo" data-theme="<?= e($next['color_theme'] ?? 'dark') ?>" aria-hidden="true">
                <div class="case-bar">
                    <span class="case-dots"><i></i><i></i><i></i></span>
                    <span class="case-address"></span>
                    <span class="case-host"><?= e($nextHost) ?></span>
                </div>
                <img src="<?= e(project_cover($next)) ?>" alt="" width="1900" height="905" loading="lazy" decoding="async">
            </div>
        </a>
        <div class="mt-8 flex justify-center">
            <a href="<?= url('/proyectos') ?>" class="ky-link">Ver todos los proyectos <?= icon('arrow-up-right', 'size-5') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>
