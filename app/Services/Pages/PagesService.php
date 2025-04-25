<?php

namespace App\Services\Pages;

use App\Services\User\UserServiceInterface;

class PagesService implements PagesServiceInterface
{
    public function getDashboardViewNameByUserRole(string $role): string
    {
        return match ($role) {
            UserServiceInterface::ROLE_SELLER => 'dashboard.supplier_index',
            UserServiceInterface::ROLE_BUYER => 'dashboard.client_index',
            UserServiceInterface::ROLE_ADMIN => 'admin.index',
        };
    }
}
