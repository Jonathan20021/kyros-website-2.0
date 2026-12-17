<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $projects = Project::published(true);

        $recentPosts = [];
        try {
            $recentPosts = Post::published(3, 0);
        } catch (Throwable $e) { $recentPosts = []; }

        render_view('home', compact('projects', 'recentPosts'), [
            'title'       => 'KYROS Solutions · Tecnología que funciona como debe',
            'description' => 'Desarrollo de software a medida, ciberseguridad avanzada, soporte IT 24/7 e infraestructura de redes para empresas que no pueden permitirse fallar.',
            'page_key'    => 'home',
        ]);
    }
}
