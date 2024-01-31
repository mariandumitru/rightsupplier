<?php

namespace App\Services;

use App\Services\VasileServiceInterface;

class VasilescoviciService implements VasileServiceInterface
{

    public function getName(): string
    {
        return 'Vasilescovici';
    }
}
