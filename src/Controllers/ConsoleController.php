<?php
declare(strict_types=1);

namespace NoaXmb\Controllers;

use NoaXmb\Models\ContentCatalog;
use NoaXmb\Models\ContentPageCatalog;
use NoaXmb\Models\ConsoleCacheCatalog;
use NoaXmb\Support\Paths;

final class ConsoleController
{
    public function __construct(private ContentCatalog $catalog, private PageController $pages)
    {
    }

    public function index(string $console, ?string $page = null): bool
    {
        if ($page !== null) {
            $viewPath = $console . '/content/' . $page . '.php';
            if (!ContentPageCatalog::isSharedPage($viewPath)) {
                return false;
            }

            return $this->pages->show($viewPath);
        }

        $view = Paths::view($console . '/index.php');
        if ($view === '') {
            return false;
        }

        $summary = $this->catalog->summarizeConsole($console);
        $totalMods = $summary['items'];
        $totalPages = $summary['pages'];
        $cacheData = ConsoleCacheCatalog::forConsole($console);
        chdir(Paths::projectRoot());
        require $view;

        return true;
    }
}
