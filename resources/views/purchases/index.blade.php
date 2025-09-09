@php use Carbon\Carbon; @endphp
<x-app-layout>
    <div class="space-y-12 py-12">

        {{-- LEAD PURCHASES --}}
        <section class="max-w-6xl mx-auto">
            <header class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('purchase.lead_purchases') }}</h2>
                    </div>
                    @if($leadPurchases->count() > 0)
                        <span
                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200">
                            {{ $leadPurchases->count() }} total
                        </span>
                    @endif
                </div>
            </header>

            @if($leadPurchases->count() === 0)
                <div
                    class="rounded-2xl border border-dashed border-gray-200 dark:border-gray-700 p-10 text-center bg-white dark:bg-gray-900">
                    <div class="mx-auto max-w-md space-y-2">
                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ __('purchase.no_lead_purchase') }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ __('purchase.when_purchase_lead') }}
                        </p>
                    </div>
                </div>
            @else
                <div
                    class="overflow-hidden rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-800 bg-white dark:bg-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
                            <thead
                                class="text-xs uppercase bg-gray-50 dark:bg-gray-800/60 text-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3">{{ __('purchase.lead') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.categories') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.price') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.currency') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.purchased_at') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach($leadPurchases as $leadPurchase)
                                    <tr class="bg-white dark:bg-gray-900 hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            @if(is_null($leadPurchase->lead_id))
                                                {{ $leadPurchase->lead_name }}
                                            @else
                                                {{ $leadPurchase?->lead?->buyer?->name ?? '—' }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $subs = app()->isLocale('ro')
                                                    ? $leadPurchase?->lead?->subcategories()->pluck('name_ro')
                                                    : $leadPurchase?->lead?->subcategories()->pluck('name');
                                            @endphp
                                            <div class="flex flex-wrap gap-1.5">
                                                @forelse(($subs ?? collect()) as $name)
                                                    <span
                                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200">
                                                        {{ $name }}
                                                    </span>
                                                @empty
                                                    <span class="text-gray-400">—</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="font-medium text-gray-900 dark:text-white">{{ $leadPurchase->price }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $leadPurchase->currency->value }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ Carbon::parse($leadPurchase->purchased_at)->format('Y-m-d H:i:s') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>

        {{-- CREDIT PACK PURCHASES --}}
        <section class="max-w-6xl mx-auto">
            <header class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('purchase.credit_purchases') }}</h2>
                    </div>
                    @if($creditPurchases->count() > 0)
                        <span
                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-200">
                            {{ $creditPurchases->count() }} total
                        </span>
                    @endif
                </div>
            </header>

            @if($creditPurchases->count() === 0)
                <div
                    class="rounded-2xl border border-dashed border-gray-200 dark:border-gray-700 p-10 text-center bg-white dark:bg-gray-900">
                    <div class="mx-auto max-w-md space-y-2">
                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ __('purchase.no_credit_purchase') }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ __('purchase.when_purchase_credits') }}
                        </p>
                    </div>
                </div>
            @else
                <div
                    class="overflow-hidden rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-800 bg-white dark:bg-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
                            <thead
                                class="text-xs uppercase bg-gray-50 dark:bg-gray-800/60 text-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3">{{ __('purchase.price') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.currency') }}</th>
                                    <th class="px-6 py-3">{{ __('purchase.purchased_at') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach($creditPurchases as $creditPurchase)
                                    <tr class="bg-white dark:bg-gray-900 hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-6 py-4">
                                            <span
                                                class="font-medium text-gray-900 dark:text-white">{{ $creditPurchase->price }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $creditPurchase->currency->value }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ Carbon::parse($creditPurchase->purchased_at)->format('Y-m-d H:i:s') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
