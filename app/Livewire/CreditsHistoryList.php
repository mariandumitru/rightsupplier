<?php

namespace App\Livewire;

use App\Models\CreditsHistory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;

class CreditsHistoryList extends Component
{
    use WithPagination;

    public int $userId;

    #[Url(keep: true)]
    public string $search = '';

    #[Url(keep: true)]
    public string $sortBy = 'created_at';

    #[Url(keep: true)]
    public string $sortDir = 'asc';

    #[Url(keep: true)]
    public int $perPage = 10;

    public function mount(int $userId): void
    {
        $this->userId = $userId;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setSortBy(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDir = $this->sortDir === 'desc' ? 'asc' : 'desc';

            return;
        }
        $this->sortBy  = $field;
        $this->sortDir = 'desc';
    }

    public function render(): View
    {
        $query = CreditsHistory::query()
                               ->with(['lead'])
                               ->where('user_id', $this->userId)
                               ->when($this->search, function (Builder $q) {
                                   $term = "%{$this->search}%";
                                   $q->where(function (Builder $qq) use ($term) {
                                       $qq->where('reason', 'like', $term)
                                          ->orWhere('amount', 'like', $term)
                                          ->orWhere('balance_after', 'like', $term)
                                          ->orWhereHas('lead', fn(Builder $lq) => $lq->where('id', 'like', $term));
                                   });
                               });

        $items = $query->orderBy($this->sortBy, $this->sortDir)->paginate($this->perPage);

        return view('livewire.credits-history-list', [
            'items' => $items,
        ]);
    }
}
