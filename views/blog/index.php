<?php require_once base_path('views/partials/icons.php'); ?>

<!-- BLOG MIDNIGHT HERO -->
<section data-nav-theme="dark" class="tw-page-hero">
    <?php partial('page-hero-bg'); ?>

    <div class="relative z-10 mx-auto max-w-[1240px] px-4 md:px-6 text-center">
        <span class="tw-badge-dark">
            <svg class="size-3.5 text-[#5b9bff]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 6.8L21.5 11l-6.9 2.2L12 20l-2.6-6.8L2.5 11l6.9-2.2L12 2z"/></svg>
            <span>Blog de Ingeniería KYROS</span>
        </span>
        <h1 class="mx-auto mt-5 max-w-[860px] text-balance text-white">
            <?php if ($activeCategory): ?>
                <span class="block text-[clamp(32px,4.8vw,60px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                    Categoría: <span class="text-display-accent text-[#8cb8ff]"><?= e($activeCategory['name']) ?></span>
                </span>
            <?php else: ?>
                <span class="block text-[clamp(34px,5vw,62px)] font-semibold leading-[1.08] tracking-[-0.03em]">
                    Lo que aprendemos
                </span>
                <span class="text-display-accent mt-1 block text-[clamp(40px,5.6vw,70px)] leading-[1.05] text-[#8cb8ff]">
                    en producción
                </span>
            <?php endif; ?>
        </h1>
        <p class="mx-auto mt-4 max-w-[620px] text-[16px] leading-[1.6] text-[#d3d5dd] sm:text-[17.5px]">
            <?= e($blogIntro) ?>
        </p>

        <?php if (!empty($categories)): ?>
            <div class="mt-8 flex flex-wrap justify-center gap-2">
                <a href="<?= url('/blog') ?>" class="rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors <?= !$activeCategory ? 'bg-[#0056fb] text-white' : 'border border-white/15 bg-white/[0.05] text-[#d5e4ff] hover:bg-white/10 hover:text-white' ?>">Todas</a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= url('/blog/categoria/' . $c['slug']) ?>"
                       class="rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors <?= ($activeCategory && $activeCategory['id'] === $c['id']) ? 'bg-[#0056fb] text-white' : 'border border-white/15 bg-white/[0.05] text-[#d5e4ff] hover:bg-white/10 hover:text-white' ?>">
                        <?= e($c['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section data-nav-theme="light" class="ky-surface-light">
    <div class="ky-wrap">
        <?php if (empty($posts)): ?>
            <div class="mx-auto max-w-[620px] rounded-[20px] border border-[#c8d7ec] bg-white p-10 text-center sm:p-12">
                <h2 class="text-[26px] font-bold tracking-[-0.025em] text-[#010d23]">Nuevos artículos técnicos en preparación</h2>
                <p class="mt-2.5 text-[15.5px] leading-[1.6] text-[#455973]">Nuestro equipo de arquitectura y ciberseguridad está documentando nuevas guías prácticas de ingeniería.</p>
                <div class="mt-7 flex justify-center">
                    <?= tw_btn('Explorar servicios', url('/services'), 'blue', 'arrow') ?>
                </div>
            </div>
        <?php else: ?>
            <?php
            $artFor = fn(array $p): string => ['arquitectura' => 'software-development', 'ciberseguridad' => 'cybersecurity', 'infraestructura' => 'network-infrastructure'][$p['category_slug'] ?? ''] ?? 'caribe';
            $lead = ($page ?? 1) === 1 ? $posts[0] : null;
            $rest = $lead ? array_slice($posts, 1) : $posts;
            ?>

            <?php if ($lead): ?>
                <a data-reveal href="<?= url('/blog/' . $lead['slug']) ?>" class="journal-lead group">
                    <div class="journal-lead__art">
                        <?php if (!empty($lead['cover_image'])): ?>
                            <img src="<?= e($lead['cover_image']) ?>" alt="" class="size-full object-cover" decoding="async">
                        <?php else: ?>
                            <div class="journal-art"><img src="<?= asset('plates/' . $artFor($lead) . '.webp') ?>" alt="" decoding="async"></div>
                        <?php endif; ?>
                    </div>
                    <div class="journal-lead__body">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <?php if (!empty($lead['category_name'])): ?>
                                <span class="rounded-full bg-[#e6f0ff] px-3 py-1 text-[12px] font-semibold text-[#004fdb]"><?= e($lead['category_name']) ?></span>
                            <?php endif; ?>
                            <span class="text-[12.5px] text-[#4c607a] tabular-nums"><?= (int) $lead['reading_time'] ?> min de lectura</span>
                        </div>
                        <h2 class="journal-lead__title"><?= e($lead['title']) ?></h2>
                        <?php if (!empty($lead['excerpt'])): ?>
                            <p class="journal-lead__excerpt"><?= e($lead['excerpt']) ?></p>
                        <?php endif; ?>
                        <div class="journal-lead__foot">
                            <time class="tabular-nums" datetime="<?= e(date('Y-m-d', strtotime($lead['published_at'] ?? $lead['created_at']))) ?>"><?= e(fecha_es($lead['published_at'] ?? $lead['created_at'], true)) ?></time>
                            <span class="journal-lead__cta">
                                <span>Leer artículo</span>
                                <span class="journal-lead__orb"><?= icon('arrow-up-right', 'size-4') ?></span>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endif; ?>

            <?php if ($rest): ?>
            <div class="<?= $lead ? 'mt-12 lg:mt-16 ' : '' ?>grid gap-7 sm:grid-cols-2 <?= count($rest) % 3 === 0 ? 'lg:grid-cols-3' : '' ?>">
                <?php foreach ($rest as $post): ?>
                    <a data-reveal href="<?= url('/blog/' . $post['slug']) ?>" class="journal-card work-card group">
                        <div class="aspect-[16/10] overflow-hidden bg-[#010d23]">
                            <?php if (!empty($post['cover_image'])): ?>
                                <img src="<?= e($post['cover_image']) ?>" alt="" class="work-card-img size-full object-cover" loading="lazy" decoding="async">
                            <?php else: ?>
                                <div class="journal-art"><img loading="lazy" src="<?= asset('plates/' . $artFor($post) . '.webp') ?>" alt=""></div>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-1 flex-col justify-between gap-4 p-6">
                            <div>
                                <div class="mb-3 flex items-center gap-2.5">
                                    <?php if (!empty($post['category_name'])): ?>
                                        <span class="rounded-full bg-[#e6f0ff] px-3 py-1 text-[12px] font-semibold text-[#004fdb]"><?= e($post['category_name']) ?></span>
                                    <?php endif; ?>
                                    <span class="text-[12.5px] text-[#4c607a] tabular-nums"><?= (int) $post['reading_time'] ?> min</span>
                                </div>
                                <h2 class="text-[20px] font-bold leading-snug tracking-[-0.02em] text-[#010d23] transition-colors group-hover:text-[#004fdb]"><?= e($post['title']) ?></h2>
                                <?php if (!empty($post['excerpt'])): ?>
                                    <p class="mt-2.5 line-clamp-3 text-[14.5px] leading-[1.6] text-[#455973]"><?= e($post['excerpt']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center justify-between border-t border-[#d4e1f2] pt-4 text-[13px] font-medium text-[#4c607a]">
                                <time class="tabular-nums" datetime="<?= e(date('Y-m-d', strtotime($post['published_at'] ?? $post['created_at']))) ?>"><?= e(fecha_es($post['published_at'] ?? $post['created_at'])) ?></time>
                                <span class="inline-flex items-center gap-1.5 font-semibold text-[#004fdb]">
                                    <span>Leer artículo</span>
                                    <?= icon('arrow-up-right', 'size-4') ?>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($totalPages > 1): ?>
                <div class="mt-14 flex items-center justify-center gap-2">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="<?= url('/blog?page=' . $i) ?>"
                           class="grid size-10 place-items-center rounded-full text-[14px] font-bold transition-colors <?= $i === $page ? 'bg-[#0056fb] text-white' : 'border border-[#c7d6ec] bg-white text-[#010d23] hover:border-[#0056fb]' ?>"
                           style="font-variant-numeric: tabular-nums;">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
