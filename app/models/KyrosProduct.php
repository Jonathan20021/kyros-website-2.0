<?php
declare(strict_types=1);

/**
 * Productos propios de KYROS (app/data/kyros-products.php). Catálogo fijo,
 * versionado con el código: no depende de la base de datos.
 */
class KyrosProduct
{
    private static ?array $rows = null;

    public static function all(): array
    {
        return self::$rows ??= require base_path('app/data/kyros-products.php');
    }

    public static function find(string $slug): ?array
    {
        return array_column(self::all(), null, 'slug')[$slug] ?? null;
    }

    /** Producto propio al que apunta una URL (mismo host), o null. */
    public static function forUrl(string $url): ?array
    {
        $host = fn(string $u): string => preg_replace('/^www\./i', '', strtolower(parse_url(trim($u), PHP_URL_HOST) ?: ''));
        $h = $host($url);
        if ($h === '') return null;
        foreach (self::all() as $p) {
            if ($host($p['url']) === $h) return $p;
        }
        return null;
    }

    /** Siguiente producto en el orden del catálogo (vuelve al primero). */
    public static function next(string $slug): ?array
    {
        $all = self::all();
        $i = array_search($slug, array_column($all, 'slug'), true);
        return ($i === false || count($all) < 2) ? null : $all[($i + 1) % count($all)];
    }

    /** URL y tamaño intrínseco de una imagen del producto, o null si no existe. */
    public static function img(string $slug, string $name): ?array
    {
        foreach (['webp', 'png', 'svg'] as $ext) {
            $rel = "img/productos/$slug/$name.$ext";
            $file = base_path("assets/$rel");
            if (!is_file($file)) continue;
            [$w, $h] = $ext === 'svg' ? [64, 64] : (getimagesize($file) ?: [0, 0]);
            return ['src' => asset($rel), 'w' => $w, 'h' => $h];
        }
        return null;
    }
}
