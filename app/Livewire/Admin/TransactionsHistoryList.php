<?php

namespace App\Livewire\Admin;

use App\Models\TransactionsHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionsHistoryList extends Component
{
    use WithPagination;

    public int $userId;

    #[Url(keep: true)]
    public string $search = '';

    // Credits table sorting/paging
    #[Url(keep: true)]
    public string $creditsSortBy  = 'purchased_at';
    #[Url(keep: true)]
    public string $creditsSortDir = 'desc';
    #[Url(keep: true)]
    public int    $creditsPerPage = 10;

    // Leads table sorting/paging
    #[Url(keep: true)]
    public string $leadsSortBy  = 'purchased_at';
    #[Url(keep: true)]
    public string $leadsSortDir = 'desc';
    #[Url(keep: true)]
    public int    $leadsPerPage = 10;

    public function mount(int $userId): void
    {
        $this->userId = $userId;
    }

    public function updatingSearch(): void
    {
        $this->resetPage('creditsPage');
        $this->resetPage('leadsPage');
    }

    public function setCreditsSortBy(string $field): void
    {
        if ($this->creditsSortBy === $field) {
            $this->creditsSortDir = $this->creditsSortDir === 'asc' ? 'desc' : 'asc';

            return;
        }
        $this->creditsSortBy  = $field;
        $this->creditsSortDir = 'asc';
    }

    public function setLeadsSortBy(string $field): void
    {
        if ($this->leadsSortBy === $field) {
            $this->leadsSortDir = $this->leadsSortDir === 'asc' ? 'desc' : 'asc';

            return;
        }
        $this->leadsSortBy  = $field;
        $this->leadsSortDir = 'asc';
    }

    public function render(): View
    {
        // Base scope
        $base = TransactionsHistory::query()->where('user_id', $this->userId);

        // Credits packs (lead_id is null)
        $creditsQuery = (clone $base)
            ->whereNull('lead_id')
            ->when($this->search, function (Builder $q) {
                $term = '%' . $this->search . '%';
                $q->where(function (Builder $qq) use ($term) {
                    $qq->where('product_type', 'like', $term)
                       ->orWhere('payment_type', 'like', $term)
                       ->orWhere('currency', 'like', $term)
                       ->orWhere('price', 'like', $term);
                });
            });

        $credits = $creditsQuery
            ->orderBy($this->creditsSortBy, $this->creditsSortDir)
            ->paginate($this->creditsPerPage, ['*'], 'creditsPage');

        // Leads purchases (lead_id not null) + eager loads to avoid N+1
        $leadsQuery = (clone $base)
            ->whereNotNull('lead_id')
            ->with(['lead.buyer', 'lead.demands.subcategory'])
            ->when($this->search, function (Builder $q) {
                $term = '%' . $this->search . '%';
                $q->where(function (Builder $qq) use ($term) {
                    $qq->where('currency', 'like', $term)
                       ->orWhere('payment_type', 'like', $term)
                       ->orWhere('price', 'like', $term)
                       ->orWhereHas('lead.buyer', fn(Builder $b) => $b->where('name', 'like', $term))
                       ->orWhereHas('lead.demands.subcategory', fn(Builder $s) => $s->where('name', 'like', $term)->orWhere('name_ro', 'like', $term))
                       ->orWhereHas('lead.demands', fn(Builder $d) => $d->where('description', 'like', $term));
                });
            });

        $leadPurchases = $leadsQuery
            ->orderBy($this->leadsSortBy, $this->leadsSortDir)
            ->paginate($this->leadsPerPage, ['*'], 'leadsPage');

        return view('livewire.admin.transactions-history-list', [
            'credits'       => $credits,
            'leadPurchases' => $leadPurchases,
        ]);
    }
}
