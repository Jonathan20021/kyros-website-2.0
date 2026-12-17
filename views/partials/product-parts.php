<?php
/**
 * Piezas compartidas por /productos y /productos/{slug}.
 * Cada producto pinta con sus propias variables: --tone, --accent, --ink.
 */

if (!function_exists('prod_vars')) {
    function prod_vars(array $p): string
    {
        $hex = fn(string $c): string => preg_match('/^#[0-9a-f]{6}$/i', $c) ? $c : '#0056fb';
        return '--tone:' . $hex($p['tone']) . ';--accent:' . $hex($p['accent']) . ';--ink:' . $hex($p['ink']) . ';';
    }

    /** Botón píldora con letras rodantes, en el color de la marca del producto. */
    function prod_btn(string $label, string $href, string $variant = 'accent', bool $external = false): string
    {
        $attrs = $external ? ' target="_blank" rel="noopener"' : '';
        return '<a href="' . e($href) . '" class="prod-btn prod-btn--' . e($variant) . ' btn-fx stagger-host"' . $attrs . '>'
             . '<span class="prod-btn__label">' . tw_stagger($label) . '</span>'
             . '<span class="prod-btn__orb">' . icon($external ? 'arrow-up-right' : 'arrow-right', 'size-[17px]') . '</span>'
             . '</a>';
    }

    function prod_icon(array $p, string $class = ''): string
    {
        $i = KyrosProduct::img($p['slug'], 'icon');
        if (!$i) return '';
        return '<img class="prod-icon ' . e($class) . '" src="' . e($i['src']) . '" alt="" width="64" height="64" decoding="async">';
    }

    function prod_host(array $p): string
    {
        return preg_replace('/^www\./i', '', parse_url($p['url'], PHP_URL_HOST) ?: '');
    }

    /** Ventana de navegador + teléfono con las capturas reales del producto. */
    function prod_stage(array $p, bool $eager = false): string
    {
        $hero = KyrosProduct::img($p['slug'], 'hero');
        $mob  = KyrosProduct::img($p['slug'], 'mobile');
        $load = $eager ? 'fetchpriority="high"' : 'loading="lazy"';
        $out  = '<div class="prod-stage" aria-hidden="true">';
        if ($hero) {
            $out .= '<div class="prod-frame prod-stage__desk">'
                  . '<div class="prod-frame__bar"><span class="prod-frame__dots"><i></i><i></i><i></i></span>'
                  . '<span class="prod-frame__url">' . e(prod_host($p)) . '</span></div>'
                  . '<img src="' . e($hero['src']) . '" width="' . $hero['w'] . '" height="' . $hero['h'] . '" alt="" ' . $load . ' decoding="async">'
                  . '</div>';
        }
        if ($mob) {
            $out .= '<div class="prod-phone prod-stage__phone">'
                  . '<img src="' . e($mob['src']) . '" width="' . $mob['w'] . '" height="' . $mob['h'] . '" alt="" loading="lazy" decoding="async">'
                  . '</div>';
        }
        return $out . '</div>';
    }
}
