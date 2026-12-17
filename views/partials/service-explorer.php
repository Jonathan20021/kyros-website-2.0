<?php
$catalogue = [
    ['software-development', 'code', 'Software a medida', 'Conectamos tus ventas, inventario y facturación en un sistema que sigue la forma de trabajar de tu equipo.', ['Plataformas web', 'ERP y CRM', 'Integración de APIs']],
    ['cybersecurity', 'shield', 'Ciberseguridad', 'Encontramos puntos débiles en aplicaciones y servidores, priorizamos las correcciones y verificamos que funcionen.', ['Auditorías', 'Protección de datos', 'Monitoreo']],
    ['technical-support', 'headset', 'Soporte técnico 24/7', 'Tus colaboradores pueden reportar incidencias a cualquier hora y seguir cada solicitud hasta su resolución en KyDesk.', ['Mesa de ayuda', 'Soporte presencial', 'Mantenimiento']],
    ['network-infrastructure', 'network', 'Infraestructura de redes', 'Diseñamos e instalamos la red que conecta tus oficinas, equipos y sucursales con acceso seguro para cada usuario.', ['Fibra óptica', 'Wi-Fi 6', 'Redes privadas']],
    ['medical-websites', 'stethoscope', 'Webs para médicos', 'Tus pacientes pueden conocer tus especialidades, consultar horarios y seguros por sede y solicitar una cita desde su celular.', ['Perfil médico', 'Citas en línea', 'SEO local']],
    ['social-media', 'megaphone', 'Redes sociales', 'Planificamos el contenido de tu marca, producimos las piezas y medimos qué campañas generan consultas comerciales.', ['Estrategia', 'Producción', 'Publicidad digital']],
];
?>
<section id="services" class="expertise" data-nav-theme="dark" aria-label="Nuestros servicios">
    <div class="ky-wrap">
        <?php if (empty($full)): ?>
            <div class="ky-heading">
                <h2 class="ky-title" data-reveal>Un equipo, <em>seis especialidades.</em></h2>
                <a class="ky-link" href="<?= url('/services') ?>">Todos los servicios <?= icon('arrow-up-right','size-5') ?></a>
            </div>
        <?php endif; ?>
        <div class="expertise-grid" data-explorer>
            <div class="expertise-list">
                <?php foreach ($catalogue as $i => [$slug, $glyph, $name, $description, $tags]): ?>
                    <details class="discipline" name="kyros-service" <?= !$i ? 'open' : '' ?>>
                        <summary><?= icon($glyph, 'size-6') ?><?= e($name) ?><span aria-hidden="true"></span></summary>
                        <div class="discipline-body">
                            <img src="<?= asset("plates/$slug.webp") ?>" width="512" height="512" alt="" loading="lazy">
                            <p><?= e($description) ?></p>
                            <ul><?php foreach ($tags as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul>
                            <a href="<?= url('/services/'.$slug) ?>" class="ky-link">Ver servicio <?= icon('arrow-up-right','size-5') ?></a>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
            <div class="instrument" aria-hidden="true">
                <span class="instrument-orbit"></span>
                <span class="instrument-orbit"></span>
                <span class="instrument-orbit"></span>
                <img src="<?= asset('plates/software-development.webp') ?>" width="512" height="512" alt="" loading="lazy">
            </div>
        </div>
    </div>
</section>
