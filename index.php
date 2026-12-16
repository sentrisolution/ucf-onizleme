<?php
/**
 * Saytın ön kontrolleri: bütün sorğular .htaccess vasitəsilə bura yönləndirilir.
 */
require __DIR__ . '/app/bootstrap.php';
require ROOT . '/app/site.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);
if (base_path() !== '' && strpos($path, base_path()) === 0) {
    $path = substr($path, strlen(base_path()));
}
$path = trim($path, '/');

// Dil prefiksi: /en, /en/... (az prefikssizdir)
foreach (array_keys(LANGS) as $l) {
    if ($l === DEFAULT_LANG) continue;
    if ($path === $l || strpos($path, $l . '/') === 0) {
        lang($l);
        $path = trim(substr($path, strlen($l)), '/');
        break;
    }
}

try {
    switch ($path) {
        case '':
        case 'index.php':
            site_home();
            break;
        case 'sitemap.xml':
            site_sitemap();
            break;
        case 'robots.txt':
            site_robots();
            break;
        case 'sorgu':
            site_send();
            break;
        case 'abune':
            site_subscribe();
            break;
        default:
            if (preg_match('#^[a-z0-9-]+$#', $path)) {
                site_page($path);
            } else {
                site_404();
            }
    }
} catch (Throwable $e) {
    error_log('[ucf] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (cfg('debug')) {
        throw $e;
    }
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Xəta</title><div style="font-family:sans-serif;max-width:520px;margin:15vh auto;text-align:center"><h1>Xəta baş verdi</h1><p>Zəhmət olmasa, bir az sonra yenidən cəhd edin.</p></div>';
}
