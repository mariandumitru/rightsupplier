<?php

namespace App\Services\Pages;

interface PagesServiceInterface
{
    public function getDashboardViewNameByUserRole(string $role): string;
}
