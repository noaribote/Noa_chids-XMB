<?php
declare(strict_types=1);

namespace NoaXmb\Controllers;

use NoaXmb\Models\ContentSearchRepository;

final class SearchController
{
    public function __construct(private ContentSearchRepository $searchRepository)
    {
    }

    public function handle(string $term): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->searchRepository->search($term));
    }
}
