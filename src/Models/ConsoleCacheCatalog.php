<?php
declare(strict_types=1);

namespace NoaXmb\Models;

use NoaXmb\Support\Paths;

final class ConsoleCacheCatalog
{
    /** @var array<string, array<string, mixed>>|null */
    private static ?array $consoles = null;

    /** @return array<string, mixed> */
    public static function forConsole(string $console): array
    {
        return self::consoles()[strtoupper($console)] ?? ['filter_default' => 'default', 'options' => [], 'games' => []];
    }

    /** @return array<string, array<string, mixed>> */
    private static function consoles(): array
    {
        if (self::$consoles === null) {
            $catalog = require Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'console-cache.php';
            self::$consoles = is_array($catalog) ? $catalog : [];
        }

        return self::$consoles;
    }
}
