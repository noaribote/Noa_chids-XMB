<?php
declare(strict_types=1);

namespace NoaXmb\Controllers;

use NoaXmb\Models\ContentPageCatalog;
use NoaXmb\Support\Paths;

final class PageController
{
    public function show(string $viewPath): bool
    {
        $contentPage = ContentPageCatalog::find($viewPath);
        if ($contentPage !== null) {
            $templates = ['catalog' => 'catalog-page', 'software' => 'software', 'gtav' => 'gtav', 'xmb' => 'xmb', 'x360-gta' => 'x360-gta', 'scripts' => 'scripts-page'];
            $template = $templates[$contentPage['template'] ?? ''] ?? $templates['catalog'];
            $view = Paths::projectRoot() . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . $template . '.php';
            if (($contentPage['template'] ?? '') === 'scripts') {
                $contentEntries = require Paths::projectRoot() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'scripts.php';
            }
            chdir(Paths::projectRoot());
            require $view;
            return true;
        }

        $view = Paths::view($viewPath);
        if ($view === '') {
            return false;
        }

        chdir(Paths::projectRoot());
        require $view;
        return true;
    }

    public function error(int $status): void
    {
        http_response_code($status);
        $errorPage = Paths::publicFile('error/' . $status . '.html');
        if ($errorPage !== '') {
            readfile($errorPage);
            return;
        }

        echo $status === 404 ? 'Page not found' : 'Access denied';
    }
}
