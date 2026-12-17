<?php
declare(strict_types=1);

class BlogController
{
    /**
     * Fallback technical articles when local DB is offline so /blog never throws HTTP 500.
     */
    private static function fallbackPosts(): array
    {
        return [
            [
                'id'               => 1,
                'slug'             => 'arquitectura-software-critico-latam',
                'title'            => 'Cómo diseñar software empresarial que escala sin deuda técnica',
                'excerpt'          => 'Principios prácticos de arquitectura modular, observabilidad y entregas por sprint para sistemas que no pueden detenerse.',
                'category_id'      => 1,
                'category_name'    => 'Arquitectura',
                'category_slug'    => 'arquitectura',
                'reading_time'     => 6,
                'views'            => 340,
                'author_name'      => 'Equipo de Ingeniería KYROS',
                'author_bio'       => 'Arquitectura de Software, Ciberseguridad e Infraestructura · Santo Domingo, RD',
                'cover_image'      => null,
                'tags'             => 'Arquitectura, SaaS, Rendimiento, Ingeniería',
                'status'           => 'published',
                'published_at'     => '2026-02-10 09:00:00',
                'created_at'       => '2026-02-10 09:00:00',
                'meta_title'       => 'Arquitectura de Software Empresarial · KYROS Blog',
                'meta_description' => 'Principios de arquitectura modular, seguridad y rendimiento para empresas en crecimiento.',
                'content'          => '<p>Cuando una empresa mediana o corporativa reemplaza hojas de cálculo o sistemas heredados por software a medida, la diferencia entre una inversión rentable y un cuello de botella radica en la <strong>arquitectura base</strong>.</p><h2>1. Modularidad orientada al dominio</h2><p>Separar reglas de negocio, integraciones externas (bancos, ERP, facturación electrónica) y capa de presentación permite evolucionar módulos sin romper la operación diaria.</p><h2>2. Seguridad y auditoría desde el día cero</h2><p>Implementar control de accesos por rol (RBAC), bitácoras inmutables y validaciones OWASP evita costosas reescrituras posteriores.</p>',
            ],
            [
                'id'               => 2,
                'slug'             => 'ciberseguridad-owasp-iso27001-empresas',
                'title'            => 'Checklist práctico de ciberseguridad para operaciones B2B en 2026',
                'excerpt'          => 'Controles esenciales de hardening, respaldos inmutables, MFA y pentesting preventivo alineados con OWASP Top 10 e ISO 27001.',
                'category_id'      => 2,
                'category_name'    => 'Ciberseguridad',
                'category_slug'    => 'ciberseguridad',
                'reading_time'     => 5,
                'views'            => 285,
                'author_name'      => 'Práctica de Ciberseguridad KYROS',
                'author_bio'       => 'Pentesting, Hardening & Respuesta SOC · KYROS Solutions',
                'cover_image'      => null,
                'tags'             => 'Ciberseguridad, OWASP, ISO27001, Pentesting',
                'status'           => 'published',
                'published_at'     => '2026-01-24 10:00:00',
                'created_at'       => '2026-01-24 10:00:00',
                'meta_title'       => 'Checklist de Ciberseguridad Empresarial · KYROS Blog',
                'meta_description' => 'Controles de seguridad preventiva, pentesting y respaldos para empresas en Latinoamérica.',
                'content'          => '<p>La mayoría de incidentes críticos que atendemos no ocurren por ataques de día cero, sino por configuraciones expuestas, credenciales sin segundo factor o copias de seguridad nunca probadas.</p><h2>Controles prioritarios</h2><ul><li><strong>Autenticación multifactor (MFA)</strong> obligatoria en correo, VPN, paneles cloud y repositorios.</li><li><strong>Segmentación de red (VLANs)</strong> separando servidores críticos, estaciones administrativas e invitados.</li><li><strong>Pruebas de penetración periódicas</strong> antes de cada lanzamiento importante.</li></ul>',
            ],
            [
                'id'               => 3,
                'slug'             => 'redes-empresariales-wifi6-cableado-certificado',
                'title'            => 'Por qué la estabilidad de tu nube empieza en tu red local y firewall',
                'excerpt'          => 'Claves para dimensionar cableado estructurado Cat6A, Wi-Fi 6 de alta densidad y redundancia WAN en oficinas y clínicas.',
                'category_id'      => 3,
                'category_name'    => 'Infraestructura',
                'category_slug'    => 'infraestructura',
                'reading_time'     => 4,
                'views'            => 210,
                'author_name'      => 'Infraestructura & Redes KYROS',
                'author_bio'       => 'Redes Certificadas, Firewalls & Soporte SLA 24/7 · KYROS Solutions',
                'cover_image'      => null,
                'tags'             => 'Redes, WiFi6, Firewall, SLA',
                'status'           => 'published',
                'published_at'     => '2026-01-08 08:30:00',
                'created_at'       => '2026-01-08 08:30:00',
                'meta_title'       => 'Infraestructura de Redes Críticas · KYROS Blog',
                'meta_description' => 'Diseño de redes empresariales, Wi-Fi 6 y firewalls con alta disponibilidad.',
                'content'          => '<p>Incluso el mejor sistema cloud o ERP falla si el cuarto de comunicaciones carece de certificación física, balanceo de enlaces WAN o políticas claras de calidad de servicio (QoS).</p><h2>Estándares que marcan la diferencia</h2><p>Certificar cada punto de red bajo normas TIA/EIA-568, documentar racks y monitorear enlaces 24/7 reduce drásticamente las caídas imprevistas.</p>',
            ],
        ];
    }

    private static function fallbackCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Arquitectura',    'slug' => 'arquitectura',    'description' => 'Diseño de sistemas y software a medida'],
            ['id' => 2, 'name' => 'Ciberseguridad',  'slug' => 'ciberseguridad',  'description' => 'Defensa ofensiva, OWASP e ISO 27001'],
            ['id' => 3, 'name' => 'Infraestructura', 'slug' => 'infraestructura', 'description' => 'Redes empresariales, Wi-Fi 6 y continuidad'],
        ];
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;
        $offset = ($page - 1) * $perPage;

        try {
            Database::pdo();
            $posts = Post::published($perPage, $offset);
            $total = Post::countPublished();
            $totalPages = max(1, (int) ceil($total / $perPage));
            $categories = Category::all();
            $blogIntro = Setting::get('blog_intro', 'Ideas, casos y aprendizajes del equipo KYROS.');
        } catch (Throwable $e) {
            $posts = self::fallbackPosts();
            $totalPages = 1;
            $categories = self::fallbackCategories();
            $blogIntro = 'Ideas, arquitectura, ciberseguridad y aprendizajes reales desde producción.';
        }

        render_view('blog.index', [
            'posts'          => $posts,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'categories'     => $categories,
            'activeCategory' => null,
            'blogIntro'      => $blogIntro,
        ], [
            'title'       => 'Blog · KYROS Solutions',
            'description' => 'Artículos, casos y reflexiones sobre software, ciberseguridad, infraestructura y soporte IT.',
        ]);
    }

    public function byCategory(string $slug): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;
        $offset = ($page - 1) * $perPage;

        try {
            Database::pdo();
            $category = Category::findBySlug($slug);
            if (!$category) abort(404, 'Categoría no encontrada');
            $posts = Post::published($perPage, $offset, (int)$category['id']);
            $total = Post::countPublished((int)$category['id']);
            $totalPages = max(1, (int) ceil($total / $perPage));
            $categories = Category::all();
        } catch (Throwable $e) {
            $categories = self::fallbackCategories();
            $category = null;
            foreach ($categories as $c) {
                if ($c['slug'] === $slug) {
                    $category = $c;
                    break;
                }
            }
            if (!$category) abort(404, 'Categoría no encontrada');
            $posts = array_values(array_filter(self::fallbackPosts(), fn($p) => $p['category_slug'] === $slug));
            $totalPages = 1;
        }

        render_view('blog.index', [
            'posts'          => $posts,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'categories'     => $categories,
            'activeCategory' => $category,
            'blogIntro'      => 'Artículos en ' . $category['name'],
        ], [
            'title'       => $category['name'] . ' · Blog · KYROS Solutions',
            'description' => $category['description'] ?? ('Artículos sobre ' . $category['name']),
        ]);
    }

    public function show(string $slug): void
    {
        $post = null;
        $related = [];

        try {
            Database::pdo();
            $post = Post::findBySlug($slug);
            if ($post && $post['status'] === 'published') {
                Post::incrementViews((int)$post['id']);
                $related = Post::related((int)$post['id'], $post['category_id'] ? (int)$post['category_id'] : null, 3);
            }
        } catch (Throwable $e) {
            foreach (self::fallbackPosts() as $fp) {
                if ($fp['slug'] === $slug) {
                    $post = $fp;
                } else {
                    $related[] = $fp;
                }
            }
        }

        if (!$post || ($post['status'] ?? 'published') !== 'published') {
            abort(404, 'Post no encontrado');
        }

        render_view('blog.single', [
            'post'    => $post,
            'related' => $related,
        ], [
            'title'       => (($post['meta_title'] ?? '') ?: $post['title']) . ' · KYROS Blog',
            'description' => ($post['meta_description'] ?? '') ?: ($post['excerpt'] ?? 'Lectura del blog KYROS'),
            'og_image'    => ($post['cover_image'] ?? '') ?: url('assets/img/og-default.jpg'),
        ]);
    }
}
