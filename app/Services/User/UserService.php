<?php

namespace App\Services\User;

use App\Jobs\CreateLanguageSetting;
use App\Jobs\NotifyAdmins;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\User;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\User as GoogleUser;
use Spatie\Permission\Models\Role;

class UserService implements UserServiceInterface
{
    public function __construct(private OfferingsServiceInterface $offeringsService, private LeadsServiceInterface $leadsService)
    {
    }

    public function getBy(string $criteria, mixed $value): ?User
    {
        return User::where($criteria, $value)->first();
    }

    public function toggleActive(User $user, bool $activate, ?string $deletedAt = null): void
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
    public function createFromGoogle(GoogleUser $googleUser, string $language): User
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

        $this->dispatchUserCreatedJobs($user);

        return $user;
    }

    public function createUserFromLandingPage(array $validated, string $role): User
    {
        try {
            $validated['first_name'] = $validated['name'];
            $validated['last_name']  = $validated['name'];
            $validated['role']       = $role;
            $user                    = $this->create($validated);

            $this->dispatchUserCreatedJobs($user);
        } catch (\Exception $e) {
            throw new Exception(sprintf('Unable to create user from landing page: %s', $e->getMessage()));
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
        return User::where('is_admin', false)
                   ->orWhere('company_id', null)
                   ->doesntHave('notifications')
                   ->orWhereHas('notifications', function (Builder $query) use ($targetDate) {
                       $query->whereNull('updated_at')
                             ->orWhereDate('updated_at', '<=', $targetDate);
                   })->get();
    }

    public function update(User $user, string $key, mixed $value): void
    {
        $user->update([$key => $value]);
    }

    public function delete(User $user): void
    {
        if ($user->company instanceof Company) {
            if (!empty($user->company->demands)) {
                foreach ($user->company->demands as $demand) {
                    $this->leadsService->deleteDemandFromLeads($demand->id);
                    $demand->delete();
                }
            }

            if (!empty($user->company->offerings)) {
                foreach ($user->company->offerings as $offering) {
                    $this->offeringsService->delete($offering);
                }
            }

            if (!empty($user->company->leads)) {
                $user->company->leads()->delete();
            }

            if (!empty($user->company->address)) {
                $user->company->address()->delete();
            }

            $user->company->delete();
        }

        $user->settings()->delete();
        $user->roles()->detach();
        $user->delete();
    }

    private function dispatchUserCreatedJobs(User $user): void
    {
        $language = App::getLocale();
        Bus::chain(
            [
                new NotifyAdmins(
                    subject: 'we have a new user',
                    content: sprintf('%s just registered', $user->getFullName())
                ),
                new SendEmail(
                    user:     $user,
                    params:   ['user' => $user, 'language' => $language],
                    template: MailServiceInterface::WELCOME_TEMPLATE,
                ),
                new CreateLanguageSetting($user, $language),
            ]
        )->dispatch();
    }
}

