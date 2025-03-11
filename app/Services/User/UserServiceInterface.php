<?php

namespace App\Services\User;


use Illuminate\Support\Collection;
use Laravel\Socialite\Contracts\User as GoogleUser;
use App\Models\User;

interface UserServiceInterface
{
    public const string ROLE_SELLER = 'seller';
    public const string ROLE_BUYER = 'buyer';
    public const string ROLE_ADMIN = 'admin';
    public const array  ROLES      = [self::ROLE_SELLER, self::ROLE_BUYER, self::ROLE_ADMIN];

    public function getBy(string $criteria, mixed $value): ?User;
    public function toggleActive(User $user, bool $activate, ?string $deletedAt = null): void;
    public function create(array $validated): User;
    public function createFromGoogle(GoogleUser $googleUser, string $language): User;
    public function createUserFromLandingPage(array $validated, string $role): User;
    public function getPlainPassword(GoogleUser $googleUser): string;
    public function getUsersWithoutCompany(string $targetDate): Collection;
    public function update(User $user, string $key, mixed $value): void;
    public function delete(User $user): void;
}
