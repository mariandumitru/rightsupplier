<?php

namespace App\Services\Transaction;

use App\Dto\TransactionsHistoryDto;

interface TransactionsHistoryServiceInterface
{
    public function create(TransactionsHistoryDto $dto): void;
}
