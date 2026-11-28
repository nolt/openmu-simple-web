<?php
/**
 * Front controller: every request nginx doesn't find as a file in wwwroot/ ends up here.
 *
 * Routes the pages (views/pages/, rendered on the server with views/layout.php in the visitor's
 * language) and the JSON endpoints (endpoints/); both get the game data from lib/GameData.php,
 * which reads the OpenMU website API (lib/OpenMuApi.php).
 */

declare(strict_types=1);

namespace SimpleWeb;

foreach (['Config', 'Http', 'ClientIp', 'Store', 'RateLimiter', 'OpenMuApi', 'GameData', 'Lang'] as $class) {
    require __DIR__ . '/lib/' . $class . '.php';
}

require __DIR__ . '/lib/helpers.php';

// Times are shown in the server time zone, given by the TZ variable of the container (TIMEZ in .env).
// Any name PHP knows counts, also old aliases like Europe/Kiev; an unknown one falls back to UTC.
$zone = Config::env('TZ', 'UTC');
try {
    new \DateTimeZone($zone);
} catch (\Exception) {
    $zone = 'UTC';
}

date_default_timezone_set($zone);

// Old cache and limit records are removed now and then, instead of by a separate job.
// The longest window is the 24 hours of the registration limit.
if (random_int(1, 100) === 1) {
    Store::cleanUp(25 * 3600);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
if ($path !== '/') {
    $path = rtrim($path, '/');
}

$isRead = $method === 'GET' || $method === 'HEAD';

if ($isRead) {
    // Every view in views/pages/ is a page: "/" is index.php, "/stats" is stats.php, and so on.
    // A new page is just a new file there (plus a link in the "nav" setting).
    $view = $path === '/' ? 'index' : substr($path, 1);
    if (preg_match('/^[a-z][a-z0-9-]*$/D', $view) && $path !== '/index' && is_file(__DIR__ . '/views/pages/' . $view . '.php')) {
        $page = [];
        $route = $path;
        ob_start();
        require __DIR__ . '/views/pages/' . $view . '.php';
        $body = ob_get_clean();
        header('Content-Type: text/html; charset=utf-8');
        // The page holds live data and depends on the language cookie; a cache in between must ask again.
        header('Cache-Control: no-cache');
        header('Vary: Cookie');
        require __DIR__ . '/views/layout.php';
        exit;
    }
}

// The site's own endpoints: [read request (GET/HEAD) or POST, path pattern, file in endpoints/].
// Each file returns a function; the parts of the path in brackets are passed to it, URL-decoded.
$routes = [
    [true, '#^/api/public/(?:server-status|online-players)$#', 'status'],
    [true, '#^/api/public/ranking$#', 'ranking'],
    [true, '#^/api/public/events$#', 'events'],
    [true, '#^/api/public/armory/([^/]+)$#', 'armory'],
    [false, '#^/api/register$#', 'register'],
    [false, '#^/api/change-password$#', 'password'],
];

foreach ($routes as [$read, $pattern, $file]) {
    if (($read ? $isRead : $method === 'POST') && preg_match($pattern, $path, $match)) {
        (require __DIR__ . '/endpoints/' . $file . '.php')(...array_map('rawurldecode', array_slice($match, 1)));
        exit;
    }
}

if (str_starts_with($path, '/api/')) {
    Http::error(404, 'NOT_FOUND', 'Not found.');
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo "Not found.\n";
