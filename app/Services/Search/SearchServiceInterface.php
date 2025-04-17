<?php

namespace App\Services\Search;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface SearchServiceInterface
{
    public function globalSearch(string $keyword): Collection;
    public function create(string $keyword, ?int $companyId = null): void;
    public function getSearchedKeywords(): LengthAwarePaginator;
    public function getTopSearchedKeywords(): Collection;
    public function getSearchResults(User $user, string $keyword): array;
}
