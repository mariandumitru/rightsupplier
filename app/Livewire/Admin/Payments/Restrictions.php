<?php

namespace App\Livewire\Admin\Payments;

use App\Enums\PaymentMethod;
use App\Enums\Product;
use App\Models\PaymentRestriction;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Restrictions extends Component
{
    /** @var array<string> */
    public array $methods = [];

    /** @var array<string> */
    public array $products = [];

    /**
     * "method|product" => bool
     *
     * @var array<string,bool>
     */
    public array $matrix = [];

    public ?string $loadingKey = null;

    public function mount(): void
    {
        $this->methods  = PaymentMethod::values();
        $this->products = Product::generalValues();

        foreach ($this->methods as $method) {
            foreach ($this->products as $product) {
                PaymentRestriction::firstOrCreate(
                    ['payment_method' => $method, 'product' => $product],
                    ['is_allowed' => true]
                );
            }
        }

        $this->reloadMatrix();
    }

    public function render()
    {
        return view('livewire.admin.payments.restrictions');
    }

    private function reloadMatrix(): void
    {
        /** @var Collection<int,PaymentRestriction> $rows */
        $rows         = PaymentRestriction::query()->get();
        $this->matrix = [];

        foreach ($rows as $row) {
            $this->matrix["{$row->payment_method}|{$row->product}"] = (bool) $row->is_allowed;
        }
    }

    public function toggle(string $method, string $product): void
    {
        $key              = "{$method}|{$product}";
        $this->loadingKey = $key;

        try {
            $next               = !($this->matrix[$key] ?? true);
            $this->matrix[$key] = $next;

            PaymentRestriction::query()
                              ->where('payment_method', $method)
                              ->where('product', $product)
                              ->update(['is_allowed' => $next]);

            session()->flash('success', 'Saved');
        } catch (\Throwable $e) {
            $this->reloadMatrix();
            throw ValidationException::withMessages([
                                                        'error' => 'Could not save. Please try again.',
                                                    ]);
        } finally {
            $this->loadingKey = null;
        }
    }

    public function enableAllFor(string $product): void
    {
        if (!in_array($product, $this->products, true)) {
            return;
        }

        PaymentRestriction::query()
                          ->whereIn('payment_method', $this->methods)
                          ->where('product', $product)
                          ->update(['is_allowed' => true]);

        $this->reloadMatrix();
        session()->flash('success', "Enabled all for {$product}");
    }

    public function disableAllFor(string $product): void
    {
        if (!in_array($product, $this->products, true)) {
            return;
        }

        PaymentRestriction::query()
                          ->whereIn('payment_method', $this->methods)
                          ->where('product', $product)
                          ->update(['is_allowed' => false]);

        $this->reloadMatrix();
        session()->flash('success', "Disabled all for {$product}");
    }

    public function resetDefaults(): void
    {
        PaymentRestriction::query()->update(['is_allowed' => true, 'start_at' => null, 'end_at' => null]);
        $this->reloadMatrix();
        session()->flash('success', 'Reset to defaults');
    }

    public function prettyMethod(string $method): string
    {
        return match ($method) {
            'card' => 'Card',
            'credit' => 'Credit',
            'bank_transfer' => 'Bank Transfer',
            default => ucfirst(str_replace('_', ' ', $method)),
        };
    }
}
