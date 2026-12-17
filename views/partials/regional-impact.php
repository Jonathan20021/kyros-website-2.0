<section class="reach text-white" data-nav-theme="dark" aria-label="Impacto regional">
    <div class="ky-wrap">
        <div class="reach-map" aria-hidden="true">
            <img src="<?= asset('plates/region.webp') ?>" width="1250" height="833" loading="lazy" alt="">
        </div>
        <div class="reach-intro">
            <h2 class="ky-title" data-reveal>Desde Santo Domingo<br><em>para Latinoamérica.</em></h2>
            <p>Trabajamos en remoto con empresas de toda la región y atendemos en persona a los equipos en República Dominicana.</p>
        </div>
        <dl class="reach-stats">
            <?php foreach ([[120,'+','Proyectos entregados'], [80,'+','Empresas activas'], [10,'+','Años de experiencia'], [99,'%','Cumplimiento de SLA']] as [$value,$suffix,$label]): ?>
                <div><dt><?= e($label) ?></dt><dd data-count="<?= $value ?>" data-suffix="<?= $suffix ?>"><?= $value . $suffix ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
