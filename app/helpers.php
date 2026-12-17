<?php
declare(strict_types=1);

/* ──────────────────────────────────────────────
   General helpers
   ────────────────────────────────────────────── */

const KYROS_PHONE = '849-256-4061';

function kyros_phone_digits(): string
{
    return '1' . str_replace('-', '', KYROS_PHONE);
}

function project_cover(array $project): string
{
    $cover = trim($project['cover_image'] ?? '');
    if ($cover === '') return asset('plates/caribe.webp');

    // The CMS may store an absolute URL. Serve mirrored KYROS uploads from
    // the current installation, without rewriting third-party image URLs.
    $host = strtolower(parse_url($cover, PHP_URL_HOST) ?? '');
    $path = parse_url($cover, PHP_URL_PATH) ?: '';
    if (in_array($host, ['', 'kyrosrd.com', 'www.kyrosrd.com'], true)
        && str_starts_with($path, '/assets/uploads/')
        && ($host === '' || is_file(base_path($path)))) {
        return url($path);
    }
    return $cover;
}

/**
 * Fecha en español sin depender de la configuración regional del servidor.
 * Corta: «10 feb 2026». Larga: «10 de febrero de 2026».
 */
function fecha_es(?string $date, bool $long = false): string
{
    $ts = $date ? strtotime($date) : false;
    if ($ts === false) return '';
    $months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
               'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $m = $months[(int) date('n', $ts) - 1];
    return $long
        ? date('j', $ts) . ' de ' . $m . ' de ' . date('Y', $ts)
        : date('j', $ts) . ' ' . ($m === 'septiembre' ? 'sept' : mb_substr($m, 0, 3)) . ' ' . date('Y', $ts);
}

function base_path(string $path = ''): string
{
    return rtrim(dirname(__DIR__), '/\\') . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
}

/**
 * Returns the base URL of the current installation, auto-detecting
 * localhost so APP_URL can stay pinned to the canonical production URL
 * without breaking local dev.
 */
function base_url(): string
{
    static $cached;
    if ($cached !== null) return $cached;

    $configured = rtrim((string) env('APP_URL', ''), '/');
    $host = $_SERVER['HTTP_HOST'] ?? '';

    $isLocal = $host && (
        str_starts_with($host, 'localhost')
        || str_starts_with($host, '127.')
        || str_starts_with($host, '192.168.')
        || str_starts_with($host, '10.')
        || str_ends_with($host, '.local')
        || str_ends_with($host, '.test')
    );

    if ($isLocal) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $scriptBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        $cached = $scheme . '://' . $host . $scriptBase;
    } else {
        $cached = $configured ?: ((!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $host);
    }
    return $cached;
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $local = base_path('assets/' . ltrim($path, '/'));
    $version = is_file($local) ? '?v=' . filemtime($local) : '';
    return base_url() . '/assets/' . ltrim($path, '/') . $version;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    // Strip script base ("/kyros") so internal routes are clean
    $scriptBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptBase && str_starts_with($uri, $scriptBase)) {
        $uri = substr($uri, strlen($scriptBase));
    }
    return '/' . ltrim($uri, '/');
}

function is_active(string $path): bool
{
    $current = rtrim(current_path(), '/') ?: '/';
    $target  = rtrim($path, '/') ?: '/';
    if ($target === '/') return $current === '/';
    return str_starts_with($current, $target);
}

function nav_link_class(string $path): string
{
    return is_active($path)
        ? 'text-white'
        : 'text-white/75 hover:text-white';
}

/**
 * Renders Techwitpro-style 3D per-character rolling label.
 */
function tw_stagger(string $label): string
{
    $chars = preg_split('//u', $label, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $count = max(1, count($chars));
    $step  = round(min(24, max(12, 360 / $count)), 2);
    $html  = '<span class="stagger-text" style="--stagger-step:' . $step . 'ms">';
    $html .= '<span class="sr-only">' . e($label) . '</span>';
    $html .= '<span aria-hidden="true" class="stagger-text__line normal-case">';
    foreach ($chars as $i => $ch) {
        $safe = $ch === ' ' ? ' ' : e($ch);
        $html .= '<span class="stagger-text__char" style="--i:' . $i . '">'
               . '<span class="stagger-text__face stagger-text__face--out">' . $safe . '</span>'
               . '<span class="stagger-text__face stagger-text__face--in">' . $safe . '</span>'
               . '</span>';
    }
    $html .= '</span></span>';
    return $html;
}

/**
 * Renders Techwitpro-style pill CTA button with 3D rolling letters and animated icon orb.
 * Variants: 'blue' | 'white' | 'dark' | 'glass' | 'outline-dark'
 * Icons: 'arrow' | 'phone' | 'mail'
 */
function tw_btn(
    string $label,
    string $href,
    string $variant = 'blue',
    string $icon = 'arrow',
    string $extraClass = '',
    string $extraAttrs = ''
): string {
    $base = 'btn-fx stagger-host group relative inline-flex items-center justify-between rounded-full font-medium '
          . '[transition:transform_0.35s_cubic-bezier(0.22,1,0.36,1),scale_0.3s_cubic-bezier(0.22,1,0.36,1),box-shadow_0.35s_ease] '
          . 'active:scale-[0.96] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056fb]';

    $isCompact = str_contains($extraClass, 'h-[42px]');
    $sizeClass = $isCompact ? '' : 'h-[54px] text-[16.5px] gap-3 pl-[20px] pr-[9px]';
    $glowLayers = '';
    $arrowSrc = asset('img/tw/arrow-up-right.svg');

    switch ($variant) {
        case 'white':
            $skin = 'bg-white text-[#010d23] shadow-[0_10px_30px_-10px_rgba(1,13,35,0.28)] hover:-translate-y-0.5';
            $orb  = 'bg-[#010d23] text-white shadow-[0_2px_21px_rgba(0,0,0,0.25)]';
            $arrowSrc = asset('img/tw/arrow-up-right.svg');
            break;
        case 'dark':
            $skin = 'bg-[#010d23] text-white shadow-[0_14px_30px_-12px_rgba(1,13,35,0.45)] hover:bg-[#071838] hover:-translate-y-0.5';
            $orb  = 'bg-white text-[#010d23] shadow-[0_2px_18px_rgba(0,0,0,0.22)]';
            $arrowSrc = asset('img/tw/arrow-up-right-dark.svg');
            break;
        case 'glass':
            $skin = 'bg-white/[0.08] text-white border border-white/15 backdrop-blur-md hover:bg-white/[0.14] hover:-translate-y-0.5';
            $orb  = 'bg-white text-[#010d23]';
            $arrowSrc = asset('img/tw/arrow-up-right-dark.svg');
            break;
        case 'outline-dark':
            $skin = 'bg-transparent text-[#010d23] border border-[#010d23]/20 hover:border-[#010d23]/45 hover:bg-[#010d23]/[0.03] hover:-translate-y-0.5';
            $orb  = 'bg-[#010d23] text-white';
            $arrowSrc = asset('img/tw/arrow-up-right.svg');
            break;
        case 'blue':
        default:
            $skin = 'overflow-hidden bg-[#0056fb] text-white shadow-[inset_0_4px_4px_0_#1e6cff,0_14px_34px_-10px_rgba(0,86,251,0.65)] hover:-translate-y-0.5';
            $orb  = 'border-2 border-[#1163ff] bg-[linear-gradient(195deg,#fff_52%,#afcaff_85%)] text-[#010d23] shadow-[0_2px_21px_rgba(0,0,0,0.25)]';
            $arrowSrc = asset('img/tw/arrow-up-right-dark.svg');
            $topGlow = e(asset('img/tw/btn-glow-top.svg'));
            $botGlow = e(asset('img/tw/btn-glow-bottom.svg'));
            $glowLayers = '<span aria-hidden="true" class="btn-blue-glow-top" style="background-image:url(\'' . $topGlow . '\')"></span>'
                        . '<span aria-hidden="true" class="btn-blue-glow-bottom" style="background-image:url(\'' . $botGlow . '\')"></span>';
            break;
    }

    $orbSize = $isCompact ? 'size-[34px]' : 'size-[38px]';

    if ($icon === 'phone') {
        $callSrc = e(asset('img/tw/icon-call-hero.svg'));
        $svg = '<img src="' . $callSrc . '" alt="" width="21" height="21" decoding="async" class="btn-fx__icon btn-fx__icon--ring size-[21px]">';
    } elseif ($icon === 'mail') {
        $mailSvg = '<svg class="size-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/></svg>';
        $svg = '<span class="grid place-items-center overflow-hidden size-[18px]">'
             . '<span class="btn-fx__icon btn-fx__icon--out">' . $mailSvg . '</span>'
             . '<span class="btn-fx__icon btn-fx__icon--in">' . $mailSvg . '</span>'
             . '</span>';
    } else {
        $aSrc = e($arrowSrc);
        $svg = '<span class="grid place-items-center overflow-hidden size-[18px]">'
             . '<img src="' . $aSrc . '" alt="" width="18" height="18" decoding="async" class="btn-fx__icon btn-fx__icon--out size-[18px]">'
             . '<img src="' . $aSrc . '" alt="" width="18" height="18" decoding="async" class="btn-fx__icon btn-fx__icon--in size-[18px]">'
             . '</span>';
    }

    return '<a href="' . e($href) . '" data-magnetic class="' . trim("$base $sizeClass $skin $extraClass") . '" ' . $extraAttrs . '>'
         . $glowLayers
         . '<span class="relative z-[1] flex-1 whitespace-nowrap text-left">' . tw_stagger($label) . '</span>'
         . '<span class="relative z-[1] grid shrink-0 place-items-center overflow-hidden rounded-full ' . $orbSize . ' ' . $orb . '">' . $svg . '</span>'
         . '</a>';
}

/**
 * Splits a phrase into masked animated words matching Techwitpro's data-anim-words reveal.
 */
function tw_words(string $text, int $baseDelayMs = 0): string
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $out = '<span class="tw-words" data-anim-words data-anim-delay="' . $baseDelayMs . '">';
    $last = count($words) - 1;
    foreach ($words as $i => $w) {
        $space = $i < $last ? '&nbsp;' : '';
        $out .= '<span class="tw-word-clip"><span data-word="true" class="tw-word" style="--w:' . $i . '">' . e($w) . $space . '</span></span>';
    }
    $out .= '</span>';
    return $out;
}

function redirect(string $to): never
{
    header('Location: ' . url(ltrim($to, '/')));
    exit;
}

function back(): never
{
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('/')));
    exit;
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    render_view('404', ['code' => $code, 'message' => $message]);
    exit;
}

function flash(string $key, $value = null)
{
    if (func_num_args() === 1) {
        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
    $_SESSION['_flash'][$key] = $value;
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? $default;
}

function set_old(array $values): void
{
    $_SESSION['_old'] = $values;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(string $token): bool
{
    return !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}

function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = explode(',', $_SERVER[$k])[0];
            return trim($ip);
        }
    }
    return '0.0.0.0';
}
