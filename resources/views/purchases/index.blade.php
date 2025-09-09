@php use Carbon\Carbon; @endphp
<x-app-layout>
    @if($purchases->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No purchases for the moment.</p>
            </div>
        </section>
    @else
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.type') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.lead') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.categories') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.price') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.currency') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('purchase.purchased_at') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchases as $purchase)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">
                                {{ __(sprintf('purchase.%s', $purchase->type->value)) }}
                            </td>
                            <td class="px-6 py-4">
                                @if($purchase->type->value === \App\Enums\PurchaseType::Lead)
                                    {{ $purchase->lead?->buyer->name }}
                                @else
                                     -
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if(App::isLocale('ro'))
                                    {{ $purchase->lead?->subcategories()->pluck('name_ro')->join(', ') }}
                                @else
                                    {{ $purchase->lead?->subcategories()->pluck('name')->join(', ') }}
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $purchase->price }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $purchase->currency->value }}
                            </td>
                            <td class="px-6 py-4">
                                {{ Carbon::parse($purchase->purchased_at)->format('Y-m-d H:i:s') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
