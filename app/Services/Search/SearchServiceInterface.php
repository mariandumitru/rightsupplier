<?php

namespace App\Services\Search;

use Illuminate\Support\Collection;

interface SearchServiceInterface
{
    public function globalSearch(string $keyword): Collection;

    public function create(string $keyword, int $companyId): void;
}
