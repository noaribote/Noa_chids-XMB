<?php
declare(strict_types=1);

namespace NoaXmb\Router;

use NoaXmb\Controllers\PageController;
use NoaXmb\Controllers\HomeController;
use NoaXmb\Controllers\ConsoleController;
use NoaXmb\Controllers\SearchController;
use NoaXmb\Support\Paths;

final class Router
{
    public function __construct(
        private HomeController $home,
        private ConsoleController $consoles,
        private PageController $pages,
        private SearchController $search
    ) {
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $path = rawurldecode((string) (parse_url($requestUri, PHP_URL_PATH) ?? '/'));
        $path = '/' . ltrim($path, '/');

        if ($method === 'GET' && isset($_GET['search']) && $_GET['search'] !== '') {
            $this->search->handle((string) $_GET['search']);
            return;
        }

        $redirects = [
            '/discord' => 'https://discord.gg/srRD8AejcZ',
            '/PS3/favicon.ico' => 'https://noachidxmb.xyz/favicon.ico',
            '/PS4/favicon.ico' => 'https://noachidxmb.xyz/favicon.ico',
            '/X360/favicon.ico' => 'https://noachidxmb.xyz/favicon.ico',
            '/PS3/index/index.html' => 'https://noachidxmb.xyz/PS3/index.php',
            '/PS4/index/index.html' => 'https://noachidxmb.xyz/PS4/index.php',
            '/X360/index/index.html' => 'https://noachidxmb.xyz/X360/index.php',
            '/cyprusv' => 'https://discord.gg/9SJWQFVUwn',
            '/REV-discordlink' => 'https://discord.gg/refive',
            '/GTA-REV' => 'https://noachidxmb.xyz/partners/REV/index.php',
            '/ZeyFoxStore' => 'https://noachidxmb.xyz/partners/ZeyFoxStore/index.html',
            '/ZeyFoxStore-changelogs' => 'https://raw.githack.com/ZeyFoxOFF/ZeyFox_Store/master/changelogs_zeyfox_store.html',
            '/ZeyFoxStore-faq' => 'https://noachidxmb.xyz/partners/ZeyFoxStore/FAQ/index.html',
            '/PPPwnUI' => 'https://noachidxmb.xyz/partners/PPPwnUI/index.php',
            '/python' => 'https://noachidxmb.xyz/partners/python/index.php',
        ];
        if (isset($redirects[$path])) {
            header('Location: ' . $redirects[$path], true, 301);
            return;
        }

        if (preg_match('~^/(PS3|PS4|PS5|WIIU|X360|32DSXL)/content/@exemple-[^/]+\.php$~i', $path)) {
            $this->pages->error(403);
            return;
        }

        if (preg_match('~^/(PS3|PS4|X360|32DSXL)/content/([^/]+)\.php$~i', $path, $contentMatch)) {
            if (!$this->consoles->index(strtoupper($contentMatch[1]), $contentMatch[2])) {
                $this->pages->error(404);
            }
            return;
        }

        if ($path === '/PS3/content/gtav-3ta') {
            $staticPage = Paths::publicRoot() . DIRECTORY_SEPARATOR . 'PS3' . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . 'gtav-3ta.html';
            if (is_file($staticPage)) {
                readfile($staticPage);
                return;
            }
        }

        if ($path === '/' || $path === '/index.php') {
            if (!$this->home->index()) {
                $this->pages->error(404);
            }
            return;
        }

        if (preg_match('~^/(PS3|PS4|X360|32DSXL)(?:/index\.php|/)?$~i', $path, $consoleMatch)) {
            if (!$this->consoles->index(strtoupper($consoleMatch[1]) === '32DSXL' ? '32DSXL' : strtoupper($consoleMatch[1]))) {
                $this->pages->error(404);
            }
            return;
        }

        if ($path === '/index.html') {
            header('Location: /', true, 301);
            return;
        }

        if ($method !== 'GET' && $method !== 'HEAD') {
            header('Allow: GET, HEAD', true, 405);
            return;
        }

        $relative = ltrim($path, '/');
        if ($relative !== '' && str_ends_with($relative, '/')) {
            $relative .= 'index.php';
        } elseif (strtolower(pathinfo($relative, PATHINFO_EXTENSION)) !== 'php') {
            $relative .= '.php';
        }
        $this->showOr404($relative);
    }

    private function showOr404(string $view): void
    {
        if (!$this->pages->show($view)) {
            $this->pages->error(404);
        }
    }
}
