<?php

namespace App\Services\User;

use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Laravel\Socialite\Contracts\User as GoogleUser;

class UserService implements UserServiceInterface
{
    public function setCompany(int $companyId): void
    {
        /** @var User $user */
        $user             = Auth::user();
        $user->company_id = $companyId;
        $user->save();
    }

    public function toggleActive(User $user, bool $activate, string $deletedAt = null): void
    {
        $user->deleted_at = $deletedAt;
        $user->is_active  = $activate;
        $user->save();
    }

    public function create(array $validated): User
    {
        /** @var User $user */
        $user = User::create($validated);
        $role = Role::firstOrCreate(['name' => $validated['role']]);
        $user->assignRole($role);

        return $user;
    }

    /**
     * @throws Exception
     */
    public function createFromGoogle(GoogleUser $googleUser): User
    {
        $name      = explode(" ", $googleUser->name);
        $firstName = $name[0];
        $lastName  = $name[1];
        $pass      = Hash::make($this->getPlainPassword($googleUser));

        $data = [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $googleUser->email,
            'password'   => $pass,
            'created_at' => Carbon::now(),
        ];

        $user = User::create($data);

        if (!$user instanceof User) {
            throw new Exception('Unable to create user.');
        }

        return $user;
    }

    public function getPlainPassword(GoogleUser $googleUser): string
    {
        $name      = explode(" ", $googleUser->name);
        $domain    = explode('@', $googleUser->email)[1];
        $domain    = explode('.', $domain)[0];
        $firstName = $name[0];
        $lastName  = $name[1];
        if (!in_array($domain, ['gmail', 'yahoo', 'outlook'])) {
            $pass = sprintf('%s%s!', ucfirst($domain), Carbon::now()->format('Y'));
        } else {
            $pass = sprintf(
                '%s%s%s!',
                ucfirst($firstName),
                ucfirst($lastName),
                Carbon::now()->format('Y')
            );
        }

        return $pass;
    }

    public function getUsersWithoutCompany(string $targetDate): Collection
    {
        return User::whereNull('company_id')
                   ->whereDate('created_at', '<=', $targetDate)
                   ->whereDoesntHave('notifications')
                   ->orwhereHas('notifications', function ($query) use ($targetDate) {
                       $query->where('name', 'user_company_reminder')
                             ->where('created_at', '<=', $targetDate);
                   })
                   ->get();
    }
}
