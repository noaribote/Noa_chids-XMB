<?php
declare(strict_types=1);

namespace NoaXmb\Models;

use NoaXmb\Support\Paths;

final class BderCatalog
{
    /** @var array<string, array<int, array<string, mixed>>>|null */
    private static ?array $pages = null;

    /** @return array<int, array<string, mixed>> */
    public static function forPage(string $page): array
    {
        return self::pages()[self::normalize($page)] ?? [];
    }

    public static function hasPage(string $page): bool
    {
        return array_key_exists(self::normalize($page), self::pages());
    }

    public static function titleCount(string $page): int
    {
        $count = 0;
        foreach (self::forPage($page) as $item) {
            $count += count($item['titles'] ?? []);
        }

        return $count;
    }

    /** @return array<string, array<int, array<string, mixed>>> */
    public static function all(): array
    {
        return self::pages();
    }

    public static function titleCountForFile(string $filePath): ?int
    {
        $legacyRoot = realpath(Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'legacy');
        $realPath = realpath($filePath);
        if ($legacyRoot === false || $realPath === false || !str_starts_with($realPath, $legacyRoot . DIRECTORY_SEPARATOR)) {
            return null;
        }

        $page = str_replace(DIRECTORY_SEPARATOR, '/', substr($realPath, strlen($legacyRoot) + 1));
        return self::hasPage($page) ? self::titleCount($page) : null;
    }

    /** @return array<string, array<int, array<string, mixed>>> */
    public static function pages(): array
    {
        if (self::$pages === null) {
            $catalog = require Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'bder.php';
            self::$pages = is_array($catalog) ? $catalog : [];
        }

        return self::$pages;
    }

    private static function normalize(string $page): string
    {
        return ltrim(str_replace('\\', '/', $page), '/');
    }
}
