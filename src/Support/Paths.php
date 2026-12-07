<?php
declare(strict_types=1);

namespace NoaXmb\Support;

final class Paths
{
    public static function projectRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function publicRoot(): string
    {
        return self::projectRoot() . DIRECTORY_SEPARATOR . 'public';
    }

    public static function view(string $relativePath): string
    {
        $relativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);
        $legacyRoot = self::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'legacy';
        $path = $legacyRoot . DIRECTORY_SEPARATOR . $relativePath;
        if (!file_exists($path)) {
            $path = self::caseInsensitivePath($legacyRoot, $relativePath);
        }
        $realPath = realpath($path);
        $viewRoot = realpath($legacyRoot);

        if ($realPath === false || $viewRoot === false || !str_starts_with($realPath, $viewRoot . DIRECTORY_SEPARATOR)) {
            return '';
        }

        return $realPath;
    }

    public static function publicFile(string $relativePath): string
    {
        $relativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);
        $realPath = realpath(self::publicRoot() . DIRECTORY_SEPARATOR . $relativePath);
        $publicRoot = realpath(self::publicRoot());

        if ($realPath === false || $publicRoot === false || !str_starts_with($realPath, $publicRoot . DIRECTORY_SEPARATOR)) {
            return '';
        }

        return $realPath;
    }

    public static function legacyDirectory(string $relativePath): string
    {
        return self::directory(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'legacy', $relativePath);
    }

    public static function publicDirectory(string $relativePath): string
    {
        return self::directory(self::publicRoot(), $relativePath);
    }

    public static function publicUrl(string $path): string
    {
        return '/' . ltrim(str_replace('\\', '/', $path), '/');
    }

    private static function directory(string $root, string $relativePath): string
    {
        $relativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);
        $realPath = realpath($root . DIRECTORY_SEPARATOR . $relativePath);
        $realRoot = realpath($root);

        if ($realPath === false || $realRoot === false || !str_starts_with($realPath, $realRoot . DIRECTORY_SEPARATOR)) {
            return '';
        }

        return $realPath;
    }

    private static function caseInsensitivePath(string $root, string $relativePath): string
    {
        $current = $root;
        foreach (explode(DIRECTORY_SEPARATOR, $relativePath) as $segment) {
            if ($segment === '') {
                continue;
            }
            $entries = scandir($current);
            if ($entries === false) {
                return $root . DIRECTORY_SEPARATOR . $relativePath;
            }
            $match = null;
            foreach ($entries as $entry) {
                if (strcasecmp($entry, $segment) === 0) {
                    $match = $entry;
                    break;
                }
            }
            if ($match === null) {
                return $root . DIRECTORY_SEPARATOR . $relativePath;
            }
            $current .= DIRECTORY_SEPARATOR . $match;
        }

        return $current;
    }
}
