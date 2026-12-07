<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $requestPath = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));
    $segments = array_values(array_filter(explode('/', trim($requestPath, '/')), static fn (string $segment): bool => $segment !== ''));
    $resolvedPath = __DIR__;
    foreach ($segments as $segment) {
        $entries = scandir($resolvedPath);
        if ($entries === false) {
            $resolvedPath = '';
            break;
        }
        $match = null;
        foreach ($entries as $entry) {
            if (strcasecmp($entry, $segment) === 0) {
                $match = $entry;
                break;
            }
        }
        if ($match === null) {
            $resolvedPath = '';
            break;
        }
        $resolvedPath .= DIRECTORY_SEPARATOR . $match;
    }
    $requestedFile = $resolvedPath !== '' ? realpath($resolvedPath) : false;
    $publicRoot = realpath(__DIR__);
    if ($requestPath !== '/' && $requestPath !== '/index.php' && $requestedFile !== false && $publicRoot !== false && str_starts_with($requestedFile, $publicRoot . DIRECTORY_SEPARATOR) && is_file($requestedFile)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';
