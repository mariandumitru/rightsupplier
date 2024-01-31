<?php

namespace App\Services;

use App\Services\VasileServiceInterface;

class VasileService implements VasileServiceInterface
{

    public function getName(): string
    {
        return 'Vasile';
    }
}
