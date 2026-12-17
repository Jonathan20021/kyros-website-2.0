<?php
declare(strict_types=1);

class ProductsController
{
    public function index(): void
    {
        render_view('products.index', [
            'products' => KyrosProduct::all(),
        ], [
            'title'       => 'Productos · Software hecho por KYROS',
            'description' => 'Apps que KYROS diseña, construye y opera: Nodo, Vela, Ferro, Kydesk, Kyros Talent, Kyros Rent Car, Kyros Commerce y Kyros Barber Cloud.',
            'og_image'    => KyrosProduct::img('nodo', 'hero')['src'] ?? url('assets/img/og-default.jpg'),
        ]);
    }

    public function show(string $slug): void
    {
        $product = KyrosProduct::find($slug);
        if (!$product) {
            abort(404, 'Producto no encontrado');
        }

        render_view('products.single', [
            'product' => $product,
            'next'    => KyrosProduct::next($slug),
        ], [
            'title'       => $product['name'] . ' · ' . $product['kind'] . ' · KYROS',
            'description' => $product['summary'],
            'og_image'    => KyrosProduct::img($slug, 'hero')['src'] ?? url('assets/img/og-default.jpg'),
        ]);
    }
}
