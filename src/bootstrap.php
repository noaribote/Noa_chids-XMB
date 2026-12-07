<?php
declare(strict_types=1);

require_once __DIR__ . '/Support/Paths.php';
require_once __DIR__ . '/Models/ContentSearchRepository.php';
require_once __DIR__ . '/Models/ContentCatalog.php';
require_once __DIR__ . '/Models/BderCatalog.php';
require_once __DIR__ . '/Models/ContentPageCatalog.php';
require_once __DIR__ . '/Models/ConsoleCacheCatalog.php';
require_once __DIR__ . '/Controllers/PageController.php';
require_once __DIR__ . '/Controllers/HomeController.php';
require_once __DIR__ . '/Controllers/ConsoleController.php';
require_once __DIR__ . '/Controllers/SearchController.php';
require_once __DIR__ . '/Router/Router.php';

use NoaXmb\Controllers\PageController;
use NoaXmb\Controllers\HomeController;
use NoaXmb\Controllers\ConsoleController;
use NoaXmb\Controllers\SearchController;
use NoaXmb\Models\ContentSearchRepository;
use NoaXmb\Models\ContentCatalog;
use NoaXmb\Router\Router;

$catalog = new ContentCatalog();
$pageController = new PageController();
$router = new Router(new HomeController($catalog), new ConsoleController($catalog, $pageController), $pageController, new SearchController(new ContentSearchRepository()));
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
