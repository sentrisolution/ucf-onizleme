<?php
/**
 * Ümumi köməkçi funksiyalar (sayt və admin panel üçün).
 */
defined('ROOT') || exit;

/* ---------- Konfiqurasiya / vəziyyət ---------- */

function cfg(string $key, $default = null)
{
    return $GLOBALS['CONFIG'][$key] ?? $default;
}

/** Cari dil (index.php URL-dən təyin edir) */
function lang(?string $set = null): string
{
    static $lang = DEFAULT_LANG;
    if ($set !== null && isset(LANGS[$set])) {
        $lang = $set;
    }
    return $lang;
}

/** Sabit interfeys yazısı cari dildə */
function t(string $az): string
{
    return lang() === 'en' ? (STR[$az] ?? $az) : $az;
}

/** Dil prefiksi: az üçün "", en üçün "/en" */
function lang_prefix(?string $l = null): string
{
    $l = $l ?? lang();
    return $l === DEFAULT_LANG ? '' : '/' . $l;
}

/** Saytın cari dildə ana səhifə URL-i */
function home_url(?string $l = null): string
{
    return base_path() . lang_prefix($l) . '/';
}

/** i18n sahəsi olan sətri cari dilə çevirir: title_en doludursa, title onunla əvəz olunur */
function loc(array $row, ?string $l = null): array
{
    $l = $l ?? lang();
    if ($l === DEFAULT_LANG) return $row;
    foreach ($row as $k => $v) {
        $sfx = '_' . $l;
        if (substr($k, -strlen($sfx)) === $sfx) {
            $base = substr($k, 0, -strlen($sfx));
            if (array_key_exists($base, $row) && trim((string)$v) !== '') {
                $row[$base] = $v;
            }
        }
    }
    return $row;
}

function entities(): array
{
    static $e = null;
    return $e ??= require ROOT . '/app/entities.php';
}

/** Saytın kök URL yolu, məs. "" və ya "/ucf" (alt qovluqda quraşdırıldıqda) */
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        $b = rtrim((string)cfg('base_path', ''), '/');
    }
    return $b;
}

function site_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
    $host = cfg('site_host') ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . base_path() . '/' . ltrim($path, '/');
}

/* ---------- Escape / mətn ---------- */

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function str_limit(string $s, int $len = 160): string
{
    $s = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($s) <= $len) return $s;
    $cut = mb_substr($s, 0, $len);
    $sp = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $sp ?: $len), ' ,.;:') . '…';
}

/** Böyük hərf: Azərbaycan dilində i → İ, ı → I qaydası ilə (brauzerdən asılı olmadan) */
function up(string $s): string
{
    if (lang() === 'az') $s = strtr($s, ['i' => 'İ', 'ı' => 'I']);
    return mb_strtoupper($s, 'UTF-8');
}

function lines_to_array(?string $s): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$s)), 'strlen'));
}

function slugify(string $s): string
{
    $map = [
        'ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c',
        'ğ' => 'g', 'Ğ' => 'g', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u',
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z',
        'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];
    $s = mb_strtolower(strtr($s, $map), 'UTF-8');
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim(substr($s, 0, 120), '-');
}

/* ---------- Tərcümələr / parametrlər ---------- */

function settings_all(): array
{
    static $s = null;
    if ($s === null) {
        $s = [];
        try {
            foreach (DB::all('SELECT k, v FROM settings') as $r) {
                $s[$r['k']] = $r['v'];
            }
        } catch (Throwable $e) {
        }
    }
    return $s;
}

/** Parametr: cari dil ingilis dilidirsə və key_en doludursa, o qaytarılır */
function setting(string $key, string $default = ''): string
{
    $s = settings_all();
    if (lang() !== DEFAULT_LANG && ($s[$key . '_' . lang()] ?? '') !== '') {
        return (string)$s[$key . '_' . lang()];
    }
    return ($s[$key] ?? '') !== '' ? (string)$s[$key] : $default;
}

/** Bəndlər siyahısı (hər sətir bir bənd) */
function setting_lines(string $key): array
{
    return lines_to_array(setting($key));
}

/** "Sol | sağ" formatlı sətirlər */
function pairs(?string $s): array
{
    $out = [];
    foreach (lines_to_array($s) as $l) {
        $p = array_map('trim', explode('|', $l, 2));
        $out[] = [$p[0], $p[1] ?? ''];
    }
    return $out;
}

function hex_color(?string $c, string $default = '#8e0f24'): string
{
    $c = trim((string)$c);
    return preg_match('/^#[0-9a-f]{6}$/i', $c) ? strtolower($c) : $default;
}

/**
 * Menyu linki: "#bolme", "@page:3", "@home" və ya tam URL.
 * Ana səhifədən kənarda "#bolme" ana səhifənin bölməsinə aparır.
 */
function resolve_link(?string $link, bool $onHome = true): string
{
    $link = trim((string)$link);
    if ($link === '' || $link === '@home') return home_url();
    if ($link[0] === '#') return $onHome ? $link : home_url() . $link;
    if (strpos($link, '@page:') === 0) {
        $row = DB::row('SELECT slug FROM pages WHERE id = ?', [(int)substr($link, 6)]);
        return $row ? home_url() . rawurlencode($row['slug']) : '#';
    }
    return $link;
}

/** Admin paneldə link seçimi üçün daxili linklər */
function link_choices(): array
{
    $out = [
        '@home' => 'Ana səhifə', '#haqqimizda' => 'Bölmə: Haqqımızda', '#mehsullar' => 'Bölmə: Məhsul istiqamətləri',
        '#ujar' => 'Bölmə: Ujar', '#istehsal' => 'Bölmə: İstehsal', '#emekdasliq' => 'Bölmə: Əməkdaşlıq forması',
        '#elaqe' => 'Bölmə: Əlaqə',
    ];
    try {
        foreach (DB::all('SELECT id, title FROM pages ORDER BY sort, id') as $r) {
            $out['@page:' . $r['id']] = 'Səhifə: ' . $r['title'];
        }
    } catch (Throwable $e) {
    }
    return $out;
}

/* ---------- URL-lər ---------- */

function asset(string $path): string
{
    $file = ROOT . '/assets/' . $path;
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return base_path() . '/assets/' . $path . $v;
}

/** Yüklənmiş fayl yolu (bazada "uploads/2025/10/x.jpg" kimi saxlanılır) */
function media_url(?string $path): string
{
    if (!$path) return '';
    if (preg_match('#^(https?:)?//#', $path)) return $path;
    return base_path() . '/' . ltrim($path, '/');
}

/* ---------- HTTP ---------- */

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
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

function csrf_check(): bool
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $t);
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['_flash'][] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/* ---------- Tarix ---------- */

function format_date(?string $d): string
{
    if (!$d) return '';
    $ts = strtotime($d);
    if (!$ts) return '';
    $months = ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avqust', 'sentyabr', 'oktyabr', 'noyabr', 'dekabr'];
    return date('j', $ts) . ' ' . $months[(int)date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

/* ---------- Fayl yükləmə ---------- */

const UPLOAD_TYPES = [
    'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'gif' => ['image/gif'],
    'webp' => ['image/webp'], 'svg' => ['image/svg+xml', 'text/xml', 'text/plain', 'application/xml'],
    'ico' => ['image/x-icon', 'image/vnd.microsoft.icon'],
    'pdf' => ['application/pdf'], 'doc' => ['application/msword', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'mp4' => ['video/mp4'],
];

/**
 * $_FILES elementini yoxlayıb uploads/YYYY/MM/ qovluğuna saxlayır.
 * @return string nisbi yol (uploads/2026/11/fayl.jpg)
 * @throws RuntimeException
 */
function handle_upload(array $file, bool $imagesOnly = false): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fayl yüklənmədi (kod ' . ($file['error'] ?? '?') . ').');
    }
    $max = (int)cfg('upload_max_mb', 20) * 1024 * 1024;
    if ($file['size'] > $max) {
        throw new RuntimeException('Fayl çox böyükdür.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $images = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'];
    if (!isset(UPLOAD_TYPES[$ext]) || ($imagesOnly && !in_array($ext, $images, true))) {
        throw new RuntimeException('Bu fayl növünə icazə verilmir: .' . $ext);
    }
    $mime = function_exists('finfo_open') ? (finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']) ?: '') : '';
    if ($mime !== '' && !in_array($mime, UPLOAD_TYPES[$ext], true)) {
        throw new RuntimeException('Faylın məzmunu uzantısına uyğun deyil.');
    }
    if ($ext === 'svg') {
        $svg = (string)file_get_contents($file['tmp_name']);
        if (preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) {
            throw new RuntimeException('SVG faylında icazəsiz kod var.');
        }
    }
    $dir = 'uploads/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $dir) && !mkdir(ROOT . '/' . $dir, 0755, true)) {
        throw new RuntimeException('Qovluq yaradıla bilmədi: ' . $dir);
    }
    $base = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'file';
    $name = $base . '.' . $ext;
    $i = 1;
    while (file_exists(ROOT . '/' . $dir . '/' . $name)) {
        $name = $base . '-' . $i++ . '.' . $ext;
    }
    if (!move_uploaded_file($file['tmp_name'], ROOT . '/' . $dir . '/' . $name)) {
        throw new RuntimeException('Fayl saxlanıla bilmədi.');
    }
    @chmod(ROOT . '/' . $dir . '/' . $name, 0644);
    $rel = $dir . '/' . $name;
    try {
        DB::insert('media', ['path' => $rel, 'name' => mb_substr($file['name'], 0, 290), 'mime' => $mime ?: $ext, 'size' => (int)$file['size'], 'created_at' => DB::now()]);
    } catch (Throwable $e) {
    }
    return $rel;
}

/* ---------- HTML təmizləmə (redaktordan gələn məzmun) ---------- */

function clean_html(string $html): string
{
    // Adminlər etibarlı istifadəçilərdir, lakin təhlükəli teqləri yenə də təmizləyirik.
    $html = preg_replace('#<(script|style|object|embed|form|input|button|meta|link)\b[^>]*>.*?</\1>#is', '', $html);
    $html = preg_replace('#<(script|object|embed|meta|link|input)\b[^>]*/?>#is', '', $html);
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);
    // iframe yalnız YouTube / Google Maps üçün
    $html = preg_replace_callback('#<iframe\b[^>]*src=["\']([^"\']+)["\'][^>]*>.*?</iframe>#is', function ($m) {
        return preg_match('#^https://(www\.)?(youtube\.com|youtube-nocookie\.com|google\.com/maps|maps\.google\.com)/#', $m[1]) ? $m[0] : '';
    }, $html);
    return trim($html);
}
