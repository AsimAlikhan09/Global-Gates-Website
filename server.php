<?php

/*
| Router for `php artisan serve`. PHP's own server sends files without compression or
| cache headers, so every page view downloaded the whole site again. Apache and Nginx
| never use this file; public/.htaccess does the same job there.
*/

$public = getcwd();
// Not parse_url(): it returns false for "//", and an empty address in the log line below stops `artisan serve`.
$path = strtok($_SERVER['REQUEST_URI'], '?') ?: '/';
$uri = urldecode($path);
$file = $uri === '/' ? false : realpath($public.$uri);

$types = [
    'css' => 'text/css; charset=utf-8', 'js' => 'text/javascript; charset=utf-8', 'svg' => 'image/svg+xml',
    'woff2' => 'font/woff2', 'webp' => 'image/webp', 'jpg' => 'image/jpeg', 'png' => 'image/png', 'mp4' => 'video/mp4',
];
$extension = strtolower(pathinfo($uri, PATHINFO_EXTENSION));

if ($file && is_file($file) && str_starts_with($file, realpath($public).DIRECTORY_SEPARATOR) && $extension !== 'php') {
    if (! isset($types[$extension])) {
        return false;
    }

    $changed = filemtime($file);
    $forever = isset($_GET['v']) || $extension === 'woff2';

    header('Content-Type: '.$types[$extension]);
    header('Cache-Control: public, max-age='.($forever ? '31536000, immutable' : '86400'));
    header('Last-Modified: '.gmdate('D, d M Y H:i:s', $changed).' GMT');

    if (strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '') >= $changed) {
        http_response_code(304);

        return true;
    }

    $body = file_get_contents($file);

    if (in_array($extension, ['css', 'js', 'svg'], true) && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
        $body = gzencode($body, 6);
        header('Content-Encoding: gzip');
        header('Vary: Accept-Encoding');
    }

    header('Content-Length: '.strlen($body));
    echo $body;

    return true;
}

file_put_contents('php://stdout', sprintf(
    "[%s] %s:%s [%s] URI: %s\n",
    date('D M j H:i:s Y'), $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_PORT'], $_SERVER['REQUEST_METHOD'], $path,
));

require_once $public.'/index.php';
