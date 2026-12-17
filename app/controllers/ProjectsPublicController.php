<?php
declare(strict_types=1);

class ProjectsPublicController
{
    public function index(): void
    {
        render_view('projects-public.index', [
            'projects' => Project::published(),
        ], [
            'title'       => 'Proyectos · KYROS Solutions',
            'description' => 'Casos de estudio: software, ciberseguridad, infraestructura y soporte que mueven negocios.',
        ]);
    }

    public function show(string $slug): void
    {
        $project = Project::publishedBySlug($slug);
        if (!$project) {
            abort(404, 'Proyecto no encontrado');
        }
        // Las apps propias viven en /productos: los enlaces viejos llevan allí.
        if ($product = KyrosProduct::forUrl($project['external_url'] ?? '')) {
            header('Location: ' . url('/productos/' . $product['slug']), true, 301);
            exit;
        }

        render_view('projects-public.single', [
            'project' => $project,
        ], [
            'title'       => $project['title'] . ' · Proyecto · KYROS',
            'description' => $project['description'] ?: ('Caso de estudio: ' . $project['title']),
            'og_image'    => project_cover($project),
        ]);
    }
}
