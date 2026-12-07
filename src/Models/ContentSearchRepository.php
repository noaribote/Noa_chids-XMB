<?php
declare(strict_types=1);

namespace NoaXmb\Models;

use NoaXmb\Support\Paths;

final class ContentSearchRepository
{
    private const CONSOLES = ['PS3', 'X360', 'PS4', '32DSXL'];

    /** @return array<int, array{file: string, match: string}> */
    public function search(string $term): array
    {
        $results = [];
        foreach (BderCatalog::all() as $page => $items) {
            $console = strtoupper(explode('/', $page)[0]);
            if (!in_array($console, self::CONSOLES, true)) {
                continue;
            }
            foreach ($items as $item) {
                if (!preg_match_all('/<h1\\b[^>]*class="h1-cheats"[^>]*>(.*?)<\\/h1>/is', (string) ($item['html'] ?? ''), $matches)) {
                    continue;
                }
                foreach ($matches[1] as $match) {
                    if (stripos($match, $term) !== false) {
                        $results[] = ['file' => Paths::publicUrl($page), 'match' => $match];
                    }
                }
            }
        }

        foreach (self::CONSOLES as $console) {
            $directories = [
                Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'legacy' . DIRECTORY_SEPARATOR . $console . DIRECTORY_SEPARATOR . 'content',
                Paths::publicRoot() . DIRECTORY_SEPARATOR . $console . DIRECTORY_SEPARATOR . 'content',
            ];

            foreach ($directories as $directory) {
                if (!is_dir($directory)) {
                    continue;
                }

                foreach (new \DirectoryIterator($directory) as $file) {
                    if (!$file->isFile() || !in_array(strtolower($file->getExtension()), ['html', 'php'], true)) {
                        continue;
                    }

                    $relativePage = $console . '/content/' . $file->getFilename();
                    if (BderCatalog::hasPage($relativePage)) {
                        continue;
                    }

                    $contents = file_get_contents($file->getPathname());
                    if ($contents === false || !preg_match_all('/<h1 class="h1-cheats">(.*?)<\/h1>/is', $contents, $matches)) {
                        continue;
                    }

                    foreach ($matches[1] as $match) {
                        if (stripos($match, $term) !== false) {
                            $results[] = [
                                'file' => Paths::publicUrl($console . '/content/' . $file->getFilename()),
                                'match' => $match,
                            ];
                        }
                    }
                }
            }
        }

        return $results;
    }
}
