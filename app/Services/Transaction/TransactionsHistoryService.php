<?php

namespace App\Services\Transaction;

use App\Dto\TransactionsHistoryDto;
use App\Models\TransactionsHistory;
use App\Traits\AuthUser;

class TransactionsHistoryService implements TransactionsHistoryServiceInterface
{
    use AuthUser;

    public function create(TransactionsHistoryDto $dto): void
    {
        TransactionsHistory::create($dto->toArray());
    }
}
