<?php
declare(strict_types=1);

namespace NoaXmb\Models;

use NoaXmb\Support\Paths;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

final class ContentCatalog
{
    private const HOME_CONSOLES = ['PS3', 'PS4', 'X360'];
    private const CONSOLES = ['PS3', 'PS4', 'X360', '32DSXL'];

    public function countItems(): int
    {
        $count = 0;
        foreach ($this->contentDirectories(self::HOME_CONSOLES) as $directory) {
            foreach (array_merge(glob($directory . DIRECTORY_SEPARATOR . '*.html') ?: [], glob($directory . DIRECTORY_SEPARATOR . '*.php') ?: []) as $filePath) {
                $contents = file_get_contents($filePath);
                $catalogTitleCount = BderCatalog::titleCountForFile($filePath);
                if ($contents !== false) {
                    $count += $catalogTitleCount ?? substr_count($contents, 'class="h1-cheats"');
                }
                // The old counter included one occurrence from each PHP page's search preamble.
                if (strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) === 'php') {
                    $count++;
                    if ($catalogTitleCount !== null) {
                        $count++;
                    }
                }
            }
        }

        foreach (ContentPageCatalog::all() as $page => $pageData) {
            $console = strtoupper(explode('/', $page)[0]);
            if (!in_array($console, self::HOME_CONSOLES, true) || !ContentPageCatalog::isSharedPage($page)) {
                continue;
            }
            $legacyFile = Paths::legacyDirectory(dirname($page));
            if ($legacyFile !== '' && is_file($legacyFile . DIRECTORY_SEPARATOR . basename($page))) {
                continue;
            }
            $count += BderCatalog::titleCount($page) + 1 + (BderCatalog::hasPage($page) ? 1 : 0);
        }

        return $count;
    }

    /** @return array{items: int, pages: int} */
    public function summarizeConsole(string $console): array
    {
        if (!in_array($console, self::CONSOLES, true)) {
            return ['items' => 0, 'pages' => 0];
        }

        $items = 0;
        $pages = 0;
        foreach ([Paths::legacyDirectory($console . '/content'), Paths::publicDirectory($console . '/content')] as $directory) {
            if ($directory === '') {
                continue;
            }

            $files = array_merge(glob($directory . DIRECTORY_SEPARATOR . '*.html') ?: [], glob($directory . DIRECTORY_SEPARATOR . '*.php') ?: []);
            foreach ($files as $filePath) {
                $contents = file_get_contents($filePath);
                $catalogTitleCount = BderCatalog::titleCountForFile($filePath);
                if ($contents !== false) {
                    $items += $catalogTitleCount ?? substr_count($contents, 'class="h1-cheats"');
                }
                if (strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) === 'php') {
                    $items++;
                    if ($catalogTitleCount !== null) {
                        $items++;
                    }
                }
                $pages++;
            }
        }

        foreach (ContentPageCatalog::all() as $page => $pageData) {
            if (strtoupper(explode('/', $page)[0]) !== $console || !ContentPageCatalog::isSharedPage($page)) {
                continue;
            }
            $legacyDirectory = Paths::legacyDirectory(dirname($page));
            if ($legacyDirectory !== '' && is_file($legacyDirectory . DIRECTORY_SEPARATOR . basename($page))) {
                continue;
            }
            $items += BderCatalog::titleCount($page) + 1 + (BderCatalog::hasPage($page) ? 1 : 0);
            $pages++;
        }

        return ['items' => $items, 'pages' => $pages];
    }

    /** @return string[] */
    public function randomFeaturedBlock(): array
    {
        $blocks = [];
        foreach (BderCatalog::all() as $page => $items) {
            if (!in_array(strtoupper(explode('/', $page)[0]), self::HOME_CONSOLES, true)) {
                continue;
            }
            foreach ($items as $item) {
                $html = $item['html'] ?? '';
                $end = stripos($html, '</div>');
                if ($end !== false) {
                    $blocks[] = substr($html, 0, $end + 6);
                }
            }
        }

        foreach (self::publicContentDirectories(self::HOME_CONSOLES) as $directory) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
            foreach ($files as $file) {
                if (!$file->isFile() || !preg_match('/\.(html|php)$/', $file->getFilename())) {
                    continue;
                }

                $contents = file_get_contents($file->getPathname());
                if ($contents === false || !preg_match_all('/<div class="bder\b[^>]*>.*?<\/div>/s', $contents, $matches)) {
                    continue;
                }

                foreach ($matches[0] as $block) {
                    if (!preg_match('/<div class="bder\b[^>]*>/', $block, $nested, PREG_OFFSET_CAPTURE, 1)) {
                        $blocks[] = $block;
                    }
                }
            }
        }

        if ($blocks === []) {
            return [];
        }

        shuffle($blocks);
        return array_slice($blocks, 0, 1);
    }

    /** @return string[] */
    private function contentDirectories(array $consoles): array
    {
        $directories = [];
        foreach ($consoles as $console) {
            foreach ([Paths::legacyDirectory($console . '/content'), Paths::publicDirectory($console . '/content')] as $directory) {
                if ($directory !== '') {
                    $directories[] = $directory;
                }
            }
        }

        return $directories;
    }

    /** @return string[] */
    private function publicContentDirectories(array $consoles): array
    {
        $directories = [];
        foreach ($consoles as $console) {
            $directory = Paths::publicDirectory($console . '/content');
            if ($directory !== '') {
                $directories[] = $directory;
            }
        }

        return $directories;
    }
}
