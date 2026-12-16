<?php
/**
 * Saytın səhifələri: ana səhifə, əlavə səhifələr, form qəbulu, sitemap.
 */
defined('ROOT') || exit;

const STEP_SVG = [
    'sprout' => '<path d="M16 29V15"/><path d="M16 19c-4 0-7-3-7-7 4 0 7 3 7 7zM16 15c0-4 3-7 7-7 0 4-3 7-7 7z"/><path d="M8 29h16"/>',
    'select' => '<circle cx="16" cy="17" r="10"/><path d="M13 7l3-3 3 3"/><path d="m11.5 17 3 3 6-6"/>',
    'drop' => '<path d="M16 4c5 7 8 11 8 15a8 8 0 0 1-16 0c0-4 3-8 8-15z"/><path d="M12.5 20a3.5 3.5 0 0 0 3.5 3.5"/>',
    'box' => '<path d="M4 10l12-6 12 6v12l-12 6-12-6z"/><path d="M4 10l12 6 12-6M16 16v12"/>',
    'truck' => '<path d="M3 8h16v14H3zM19 13h5l4 4v5h-9"/><circle cx="8" cy="24" r="2.5"/><circle cx="23" cy="24" r="2.5"/>',
    'leaf' => '<path d="M6 26C6 13 13 6 27 6c0 14-7 21-20 21z"/><path d="M6 26 18 14"/>',
    'flask' => '<path d="M12 4h8M13 4v8L6 25a2 2 0 0 0 2 3h16a2 2 0 0 0 2-3l-7-13V4"/><path d="M9 20h14"/>',
    'snow' => '<path d="M16 3v26M4.7 9.5l22.6 13M27.3 9.5 4.7 22.5M12 5l4 3 4-3M12 27l4-3 4 3"/>',
    'sun' => '<circle cx="16" cy="16" r="6"/><path d="M16 3v3M16 26v3M3 16h3M26 16h3M6.8 6.8l2.1 2.1M23.1 23.1l2.1 2.1M6.8 25.2l2.1-2.1M23.1 8.9l2.1-2.1"/>',
    'heart' => '<path d="M16 27S4 20 4 11.5A6.5 6.5 0 0 1 16 8a6.5 6.5 0 0 1 12 3.5C28 20 16 27 16 27z"/>',
];

/** Uçan meyvə parçalarının sabit mövqeləri: x, y, bucaq, dərinlik */
const FL_SLOTS = [
    1 => ['36%', '9%', '-18deg', '.6', ''],
    2 => ['69%', '68%', '22deg', '1', ''],
    3 => ['63%', '9%', '14deg', '.4', ''],
    4 => ['-4%', '70%', '-12deg', '1.6', 'blur'],
];

function render(string $tpl, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require ROOT . '/templates/' . $tpl . '.php';
    $content = ob_get_clean();
    require ROOT . '/templates/layout.php';
}

function active(string $table): array
{
    return array_map('loc', DB::all('SELECT * FROM ' . DB::ident($table) . ' WHERE status = 1 ORDER BY sort ASC, id ASC'));
}

function menu_items(string $where): array
{
    return array_map('loc', DB::all('SELECT * FROM menu_items WHERE status = 1 AND ' . $where . ' = 1 ORDER BY sort ASC, id ASC'));
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}

/** Başlıq: əsas hissə + rəngli (em) hissə */
function title_em(string $title, string $em): string
{
    return e($title) . ($em !== '' ? ' <em>' . e($em) . '</em>' : '');
}

function step_icon(string $k): string
{
    return '<svg viewBox="0 0 32 32" aria-hidden="true">' . (STEP_SVG[$k] ?? STEP_SVG['sprout']) . '</svg>';
}

/** Şəkil ölçüsü (CLS-in qarşısını almaq üçün width/height) */
function img_size(string $path): array
{
    static $cache = [];
    if (isset($cache[$path])) return $cache[$path];
    $w = $h = 0;
    $file = ROOT . '/' . ltrim($path, '/');
    if ($path !== '' && !preg_match('#^(https?:)?//#', $path) && is_file($file) && !preg_match('/\.svg$/i', $file)) {
        $s = @getimagesize($file);
        if ($s) [$w, $h] = $s;
    }
    return $cache[$path] = [$w, $h];
}

function img_attrs(string $path): string
{
    [$w, $h] = img_size($path);
    return 'src="' . e(media_url($path)) . '"' . ($w ? ' width="' . $w . '" height="' . $h . '"' : '');
}

/** Rəngin çaları saxlanılır, parlaqlığı $l (0..1) olur */
function shade(string $hex, float $l): string
{
    [$r, $g, $b] = array_map(fn($x) => $x / 255, sscanf($hex, '#%02x%02x%02x'));
    $max = max($r, $g, $b);
    $min = min($r, $g, $b);
    $h = $sat = 0;
    $d = $max - $min;
    if ($d > 0) {
        $L = ($max + $min) / 2;
        $sat = $d / (1 - abs(2 * $L - 1));
        if ($max === $r) $h = fmod(($g - $b) / $d, 6);
        elseif ($max === $g) $h = ($b - $r) / $d + 2;
        else $h = ($r - $g) / $d + 4;
        $h *= 60;
        if ($h < 0) $h += 360;
    }
    $sat = min(1, $sat * .9);
    $c = (1 - abs(2 * $l - 1)) * $sat;
    $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
    $m = $l - $c / 2;
    $k = (int)floor($h / 60) % 6;
    [$r, $g, $b] = [[$c, $x, 0], [$x, $c, 0], [0, $c, $x], [0, $x, $c], [$x, 0, $c], [$c, 0, $x]][$k];
    return sprintf('#%02x%02x%02x', (int)round(($r + $m) * 255), (int)round(($g + $m) * 255), (int)round(($b + $m) * 255));
}

/** Slaydın mətn tonuna görə rəng dəyişənləri */
function slide_vars(array $s): string
{
    $bg = hex_color($s['bg'] ?? '', '#8e0f24');
    $word = hex_color($s['word_color'] ?? '', $bg);
    if (($s['tone'] ?? 'light') === 'dark') {
        // Tünd mətn fonun öz çalarından alınır (mavi fonda tünd göy, sarıda tünd qəhvəyi)
        $ink = shade($bg, .15);
        $mut = shade($bg, .3);
        [$r, $g, $b] = sscanf($ink, '#%02x%02x%02x');
        return "--bg:$bg;--word:$word;--ink:$ink;--mut:$mut;--line2:rgba($r,$g,$b,.2);--panel:rgba(255,255,255,.3)";
    }
    return "--bg:$bg;--word:$word;--ink:#fff;--mut:rgba(255,255,255,.74);--line2:rgba(255,255,255,.22);--panel:rgba(255,255,255,.08)";
}

/* ---------- Səhifələr ---------- */

function site_home(): void
{
    render('home', [
        'slides' => active('slides'),
        'lines' => active('product_lines'),
        'products' => active('products'),
        'steps' => active('steps'),
        'meta' => [
            'title' => setting('meta_title', setting('site_name', 'UCF')),
            'desc' => setting('meta_desc'),
            'canonical' => site_url(ltrim(lang_prefix() . '/', '/')),
            'alt' => '',
        ],
        'isHome' => true,
    ]);
}

function site_page(string $slug): void
{
    $page = DB::row('SELECT * FROM pages WHERE slug = ? AND status = 1', [$slug]);
    if (!$page) {
        site_404();
        return;
    }
    $page = loc($page);
    render('page', [
        'page' => $page,
        'meta' => [
            'title' => ($page['meta_title'] ?: $page['title']) . ' | ' . setting('site_name', 'UCF'),
            'desc' => $page['meta_desc'] ?: str_limit($page['excerpt'] ?: strip_tags((string)$page['content']), 160),
            'canonical' => site_url(ltrim(lang_prefix() . '/', '/') . rawurlencode($page['slug'])),
            'alt' => rawurlencode($page['slug']),
            'image' => $page['image'],
        ],
        'isHome' => false,
    ]);
}

function site_404(): void
{
    http_response_code(404);
    render('404', ['meta' => ['title' => t('Səhifə tapılmadı') . ' | ' . setting('site_name', 'UCF'), 'noindex' => true], 'isHome' => false]);
}

/* ---------- Formlar (JSON) ---------- */

function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

function too_many(string $table, int $max, int $minutes): bool
{
    $col = $table === 'messages' ? 'created_at' : 'created';
    $where = $table === 'messages' ? 'ip = ? AND ' : '';
    $params = $table === 'messages' ? [client_ip()] : [];
    $params[] = date('Y-m-d H:i:s', time() - $minutes * 60);
    return (int)DB::val("SELECT COUNT(*) FROM $table WHERE $where$col > ?", $params) >= $max;
}

function site_send(): void
{
    if (!is_post()) {
        json_out(['ok' => false, 'error' => t('Yanlış sorğu.')], 405);
        return;
    }
    // Spam qoruması: gizli sahə doludursa, uğurlu kimi cavab ver, saxlama
    if (trim((string)($_POST['website'] ?? '')) !== '') {
        json_out(['ok' => true]);
        return;
    }
    $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 190);
    $phone = mb_substr(trim((string)($_POST['phone'] ?? '')), 0, 60);
    $email = mb_substr(trim((string)($_POST['email'] ?? '')), 0, 190);
    $company = mb_substr(trim((string)($_POST['company'] ?? '')), 0, 190);
    $msg = mb_substr(trim((string)($_POST['msg'] ?? '')), 0, 5000);
    $topics = array_slice(array_filter(array_map(fn($t) => mb_substr(trim((string)$t), 0, 80), (array)($_POST['topic'] ?? [])), 'strlen'), 0, 12);

    if ($name === '' || $phone === '') {
        json_out(['ok' => false, 'error' => t('Ad və telefon mütləqdir.')], 422);
        return;
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_out(['ok' => false, 'error' => t('E-poçt ünvanı düzgün deyil.')], 422);
        return;
    }
    if (too_many('messages', 5, 10)) {
        json_out(['ok' => false, 'error' => t('Çox sayda sorğu göndərildi. Bir az sonra yenidən cəhd edin.')], 429);
        return;
    }
    $subject = implode(', ', $topics);
    DB::insert('messages', [
        'name' => $name, 'company' => $company, 'email' => $email, 'phone' => $phone, 'subject' => mb_substr($subject, 0, 290),
        'message' => $msg, 'source' => mb_substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 290), 'lang' => lang(),
        'ip' => client_ip(), 'is_read' => 0, 'created_at' => DB::now(),
    ]);

    $to = setting('notify_email');
    if ($to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL) && function_exists('mail')) {
        $host = preg_replace('/[^a-z0-9.-]/i', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $body = "Dil: " . strtoupper(lang()) . "\nAd: $name\nŞirkət: $company\nTelefon: $phone\nE-poçt: $email\nMəhsullar: $subject\n\n$msg\n";
        $headers = "From: UCF sayt <noreply@$host>\r\nContent-Type: text/plain; charset=UTF-8";
        if ($email !== '') $headers .= "\r\nReply-To: $email";
        @mail($to, '=?UTF-8?B?' . base64_encode('Saytdan yeni sorğu: ' . $name) . '?=', $body, $headers);
    }
    json_out(['ok' => true]);
}

function site_subscribe(): void
{
    if (!is_post()) {
        json_out(['ok' => false], 405);
        return;
    }
    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || trim((string)($_POST['website'] ?? '')) !== '') {
        json_out(['ok' => false, 'error' => t('E-poçt ünvanı düzgün deyil.')], 422);
        return;
    }
    if (too_many('subscribers', 200, 60)) {
        json_out(['ok' => false, 'error' => t('Bir az sonra yenidən cəhd edin.')], 429);
        return;
    }
    if (!DB::val('SELECT id FROM subscribers WHERE email = ?', [$email])) {
        DB::insert('subscribers', ['email' => $email, 'created' => DB::now(), 'created_at' => DB::now(), 'updated_at' => DB::now()]);
    }
    json_out(['ok' => true]);
}

/* ---------- Sitemap / robots ---------- */

function site_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $pages = DB::all('SELECT slug, updated_at FROM pages WHERE status = 1');
    foreach (array_keys(LANGS) as $l) {
        $pre = ltrim(lang_prefix($l) . '/', '/');
        echo '<url><loc>' . e(site_url($pre)) . '</loc></url>' . "\n";
        foreach ($pages as $p) {
            echo '<url><loc>' . e(site_url($pre . rawurlencode($p['slug']))) . '</loc>' . ($p['updated_at'] ? '<lastmod>' . date('Y-m-d', strtotime($p['updated_at'])) . '</lastmod>' : '') . '</url>' . "\n";
        }
    }
    echo '</urlset>';
}

function site_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin/\nDisallow: /install/\n\nSitemap: " . site_url('sitemap.xml') . "\n";
}
