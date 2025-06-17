<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\User\UserServiceInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    public string $search  = '';
    public string $sortBy  = 'first_name';
    public string $sortDir = 'asc';
    public string $role    = UserServiceInterface::ROLE_SELLER;
    public int    $perPage = 10;

    public ?User $managingCreditsFor    = null;
    public ?User $confirmingDeletionFor = null;

    /**
     * Set the sorting field and direction.
     *
     * @param string $field
     *
     * @return void
     */
    public function setSortBy(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDir = ($this->sortDir == 'asc') ? 'desc' : 'asc';

            return;
        }

        $this->sortBy  = $field;
        $this->sortDir = 'asc';
    }

    /**
     * Reset pagination when the search query is updated.
     *
     * @return void
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Sets the user for the "Add Credits" modal.
     *
     * @param User $user
     *
     * @return void
     */
    public function openAddCreditsModal(User $user): void
    {
        $this->managingCreditsFor = $user;
    }

    /**
     * Sets the user for the "Delete" confirmation modal.
     *
     * @param User $user
     *
     * @return void
     */
    public function openDeleteModal(User $user): void
    {
        $this->confirmingDeletionFor = $user;
    }

    /**
     * Clears modal state, effectively closing any open modal.
     *
     * @return void
     */
    public function closeModal(): void
    {
        $this->managingCreditsFor    = null;
        $this->confirmingDeletionFor = null;
    }

    /**
     * Render the component.
     *
     * @return View
     */
    public function render(): View
    {
        $users = User::query()
                     ->with(['company.leads'])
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
                     })
                     ->selectRaw(
                         'users.*,
                          companies.name as company_name,
                          (select count(*) from offerings where offerings.company_id = users.company_id) as offerings_count'
                     )
                     ->orderBy($this->sortBy, $this->sortDir)
                     ->paginate($this->perPage);

        return view('livewire.admin.user-list', [
            'users' => $users,
        ]);
    }
}
