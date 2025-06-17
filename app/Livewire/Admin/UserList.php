<?php

namespace App\Livewire\Admin;

// ✅ Add this import
use Livewire\Attributes\Url;
use App\Models\User;
use App\Services\User\UserServiceInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    // ✅ Add the #[Url] attribute here.
    // This will make the URL look like ".../users?view=seller"
    #[Url(as: 'view', keep: true)]
    public string $role = UserServiceInterface::ROLE_SELLER;

    public string $search  = '';
    public string $sortBy  = 'first_name';
    public string $sortDir = 'asc';
    public int    $perPage = 10;

    public ?User $managingCreditsFor    = null;
    public ?User $confirmingDeletionFor = null;

    public function updatedRole(string $value): void
    {
        $this->sortBy  = 'first_name';
        $this->sortDir = 'asc';

        $this->resetPage();
    }

    public function setSortBy(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDir = ($this->sortDir == 'asc') ? 'desc' : 'asc';

            return;
        }
        $this->sortBy  = $field;
        $this->sortDir = 'asc';
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openAddCreditsModal(User $user): void
    {
        $this->managingCreditsFor = $user;
    }

    public function openDeleteModal(User $user): void
    {
        $this->confirmingDeletionFor = $user;
    }

    public function closeModal(): void
    {
        $this->managingCreditsFor    = null;
        $this->confirmingDeletionFor = null;
    }

    public function render(): View
    {
        $query = User::query()
                     ->leftJoin('companies', 'users.company_id', '=', 'companies.id')
                     ->whereHas('roles', fn(Builder $query) => $query->where('name', $this->role))
                     ->when($this->search, function (Builder $query) {
                         $query->where(function (Builder $q) {
                             $q->where('users.first_name', 'like', "%{$this->search}%")
                               ->orWhere('users.last_name', 'like', "%{$this->search}%")
                               ->orWhere('users.email', 'like', "%{$this->search}%")
                               ->orWhere('companies.name', 'like', "%{$this->search}%")
                               ->orWhere('companies.email', 'like', "%{$this->search}%");
                         });
                     });

        if ($this->role === UserServiceInterface::ROLE_SELLER) {
            $query->with(['company.leads'])
                  ->selectRaw('users.*, companies.name as company_name, (select count(*) from offerings where offerings.company_id = users.company_id) as offerings_count');
        } else {
            $query->with(['company.address', 'company.demands'])
                  ->selectRaw('users.*, companies.name as company_name, (select count(*) from demands where demands.company_id = users.company_id) as demands_count');
        }

        $users = $query->orderBy($this->sortBy, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.user-list', [
            'users' => $users,
        ]);
    }
}
