<section id="work" class="casebook" data-nav-theme="light" aria-label="Casos de estudio">
    <div class="ky-wrap">
        <?php if (empty($full)): ?>
            <div class="ky-heading">
                <h2 class="ky-title" data-reveal>Proyectos <em>destacados.</em></h2>
                <a class="ky-link" href="<?= url('/proyectos') ?>">Ver todos los proyectos <?= icon('arrow-up-right','size-5') ?></a>
            </div>
        <?php endif; ?>
        <?php if (!$items): ?>
            <p>Próximamente más proyectos.</p>
        <?php endif; ?>
        <?php $hasLead = !empty($full) && count($items) % 2 === 1 && count($items) > 2; ?>
        <div class="case-grid">
            <?php foreach ($items as $i => $case):
                $isLead = $hasLead && $i === 0;
                $host = parse_url($case['external_url'] ?? '', PHP_URL_HOST) ?: '';
                $host = preg_replace('/^www\./i', '', $host);
                $theme = $case['color_theme'] ?? 'dark';
            ?>
                <a data-reveal class="case-item<?= $isLead ? ' case-item--lead' : '' ?>" href="<?= e(url('/proyectos/' . $case['slug'])) ?>"
                   aria-label="<?= e('Ver caso ' . $case['title']) ?>">
                    <div class="case-photo" data-theme="<?= e($theme) ?>">
                        <div class="case-bar" aria-hidden="true">
                            <span class="case-dots"><i></i><i></i><i></i></span>
                            <span class="case-address"></span>
                            <span class="case-host"><?= e($host) ?></span>
                            <?php if (!empty($case['year'])): ?><span><?= e((string)$case['year']) ?></span><?php endif; ?>
                        </div>
                        <img src="<?= e(project_cover($case)) ?>" alt="" width="1900" height="905" <?= $isLead ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
                    </div>
                    <?php if ($isLead): ?>
                    <div class="case-lead-body">
                        <small>Caso <?= sprintf('%02d', $i + 1) ?><?php if (!empty($case['year'])): ?> · <?= e((string) $case['year']) ?><?php endif; ?></small>
                        <h2><?= e($case['title']) ?></h2>
                        <p><?= e($case['description'] ?? '') ?></p>
                        <?php if (!empty($case['tags'])): ?>
                            <ul class="case-lead-tags" aria-label="Disciplinas">
                                <?php foreach (array_filter(array_map('trim', explode(',', $case['tags']))) as $tag): ?>
                                    <li><?= e($tag) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <span class="case-lead-cta">Ver el caso <span><?= icon('arrow-up-right', 'size-5') ?></span></span>
                    </div>
                    <?php else: ?>
                    <div class="case-caption">
                        <div>
                            <small>Caso <?= sprintf('%02d', $i + 1) ?></small>
                            <?php if (empty($full)): ?>
                                <h3><?= e($case['title']) ?></h3>
                            <?php else: ?>
                                <h2><?= e($case['title']) ?></h2>
                            <?php endif; ?>
                        </div>
                        <span><?= icon('arrow-up-right', 'size-5') ?></span>
                    </div>
                    <p><?= e($case['description'] ?? '') ?></p>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
