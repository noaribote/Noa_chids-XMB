<?php
declare(strict_types=1);

namespace NoaXmb\Models;

use NoaXmb\Support\Paths;

final class ContentPageCatalog
{
    /** @var array<string, array<string, mixed>>|null */
    private static ?array $pages = null;

    /** @return array<string, mixed>|null */
    public static function find(string $viewPath): ?array
    {
        $key = ltrim(str_replace('\\', '/', $viewPath), '/');
        $pages = self::pages();
        if (isset($pages[$key])) {
            return $pages[$key];
        }
        foreach ($pages as $pageKey => $page) {
            if (strcasecmp($pageKey, $key) === 0) {
                return $page;
            }
        }

        return null;
    }

    public static function isSharedPage(string $viewPath): bool
    {
        return self::find($viewPath) !== null;
    }

    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return self::pages();
    }

    /** @return array<string, array<string, mixed>> */
    private static function pages(): array
    {
        if (self::$pages === null) {
            $catalog = require Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'content-pages.php';
            self::$pages = is_array($catalog) ? $catalog : [];
        }

        return self::$pages;
    }
}
