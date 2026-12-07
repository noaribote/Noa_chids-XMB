<?php
declare(strict_types=1);

namespace NoaXmb\Controllers;

use NoaXmb\Models\ContentCatalog;
use NoaXmb\Support\Paths;

final class HomeController
{
    public function __construct(private ContentCatalog $catalog)
    {
    }

    public function index(): bool
    {
        $view = Paths::view('index.php');
        if ($view === '') {
            return false;
        }

        $totalMods = $this->catalog->countItems();
        $message = $totalMods . ' Items';
        $selectedBders = $this->catalog->randomFeaturedBlock();
        chdir(Paths::projectRoot());
        require $view;

        return true;
    }
}
