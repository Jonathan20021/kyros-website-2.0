<?php require_once base_path('views/partials/icons.php'); ?>

<!-- BLOG ARTICLE MIDNIGHT HERO -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[820px] px-4 md:px-6">
        <div class="flex flex-wrap items-center gap-2.5 text-[13px]">
            <a href="<?= url('/blog') ?>" class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.05] px-3.5 py-1 font-medium text-[#d7e5ff] transition-colors hover:bg-white/10 hover:text-white">
                <?= icon('arrow-right', 'size-3.5 rotate-180') ?>
                <span>Blog</span>
            </a>
            <?php if (!empty($post['category_name'])): ?>
                <a href="<?= url('/blog/categoria/' . $post['category_slug']) ?>" class="rounded-full bg-[#0056fb]/30 px-3.5 py-1 font-semibold text-[#9ec5ff] hover:bg-[#0056fb]/45"><?= e($post['category_name']) ?></a>
            <?php endif; ?>
        </div>

        <h1 class="mt-5 text-balance text-[clamp(30px,4.6vw,54px)] font-semibold leading-[1.1] tracking-[-0.032em] text-white">
            <?= e($post['title']) ?>
        </h1>

        <?php if (!empty($post['excerpt'])): ?>
            <p class="mt-4 max-w-[68ch] text-[17.5px] leading-[1.6] text-[#d3d5dd]">
                <?= e($post['excerpt']) ?>
            </p>
        <?php endif; ?>

        <div class="mt-7 flex items-center gap-3.5 border-t border-white/15 pt-5">
            <div class="grid size-10 place-items-center rounded-full bg-[#0056fb] text-[15px] font-bold text-white">
                <?= e(strtoupper(substr($post['author_name'] ?? 'K', 0, 1))) ?>
            </div>
            <div>
                <div class="text-[14.5px] font-semibold text-white"><?= e($post['author_name'] ?? 'KYROS Solutions') ?></div>
                <div class="text-[12.5px] text-[#b9cde9] tabular-nums">
                    <time datetime="<?= e(date('Y-m-d', strtotime($post['published_at'] ?? $post['created_at']))) ?>"><?= e(fecha_es($post['published_at'] ?? $post['created_at'], true)) ?></time>
                    · <?= (int) $post['reading_time'] ?> min de lectura
                </div>
            </div>
        </div>
    </div>
</section>

<div class="reading-progress" aria-hidden="true"></div>

<article data-nav-theme="light" class="ky-surface-light">
    <div class="mx-auto max-w-[820px] px-4 md:px-6">
        <?php if (!empty($post['cover_image'])): ?>
            <img src="<?= e($post['cover_image']) ?>" alt="<?= e($post['title']) ?>" class="mb-10 w-full rounded-[16px] border border-[#c8d7ec] object-cover" style="max-height: 460px;">
        <?php endif; ?>

        <div class="prose-kyros max-w-[70ch]">
            <?= $post['content'] ?? '' ?>
        </div>

        <?php if (!empty($post['tags'])): ?>
            <div class="mt-12 flex flex-wrap gap-2 border-t border-[#c8d7ec] pt-8">
                <?php foreach (array_map('trim', explode(',', $post['tags'])) as $tag): if ($tag): ?>
                    <span class="rounded-full bg-[#e6f0ff] px-3.5 py-1 text-[12.5px] font-semibold text-[#004fdb]">#<?= e($tag) ?></span>
                <?php endif; endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="ky-caribe-panel mt-14">
            <h2>¿Necesitas apoyo de ingeniería <em>en este tema?</em></h2>
            <p>Conversa directamente con nuestro equipo senior y recibe una hoja de ruta técnica en 48 horas.</p>
            <div class="mt-6 flex flex-wrap gap-3.5">
                <?= tw_btn('Describir mi proyecto', url('/hablemos#form'), 'blue', 'arrow') ?>
                <?= tw_btn('Contacto directo', url('/contact#form'), 'glass', 'arrow') ?>
            </div>
        </div>
    </div>
</article>

<?php if (!empty($related)): ?>
<section data-nav-theme="light" class="ky-surface-tint">
    <div class="ky-wrap">
        <h2 class="mb-8 text-[28px] font-bold tracking-[-0.025em] text-[#010d23]">Artículos relacionados</h2>
        <?php $artFor = fn(array $p): string => ['arquitectura' => 'software-development', 'ciberseguridad' => 'cybersecurity', 'infraestructura' => 'network-infrastructure'][$p['category_slug'] ?? ''] ?? 'caribe'; ?>
        <div class="grid gap-6 sm:grid-cols-2 <?= count($related) >= 3 ? 'lg:grid-cols-3' : '' ?>">
            <?php foreach ($related as $rp): ?>
                <a href="<?= url('/blog/' . $rp['slug']) ?>" class="journal-card work-card group">
                    <div class="aspect-[16/9] overflow-hidden bg-[#010d23]">
                        <?php if (!empty($rp['cover_image'])): ?>
                            <img src="<?= e($rp['cover_image']) ?>" alt="" class="work-card-img size-full object-cover" loading="lazy" decoding="async">
                        <?php else: ?>
                            <div class="journal-art"><img loading="lazy" src="<?= asset('plates/' . $artFor($rp) . '.webp') ?>" alt=""></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-1 flex-col gap-3 p-6">
                        <div class="flex items-center gap-2.5">
                            <?php if (!empty($rp['category_name'])): ?>
                                <span class="rounded-full bg-[#e6f0ff] px-3 py-1 text-[12px] font-semibold text-[#004fdb]"><?= e($rp['category_name']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($rp['reading_time'])): ?>
                                <span class="text-[12.5px] text-[#4c607a] tabular-nums"><?= (int) $rp['reading_time'] ?> min</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-[19px] font-bold leading-snug tracking-[-0.015em] text-[#010d23] transition-colors group-hover:text-[#004fdb]"><?= e($rp['title']) ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
