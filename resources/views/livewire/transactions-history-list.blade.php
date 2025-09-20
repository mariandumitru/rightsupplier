<div class="space-y-8">
    <!-- Header + Search -->
    <div
        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700">
        <div class="md:col-span-1">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input type="search" wire:model.live.debounce.300ms="search"
                       class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                       placeholder="Search by product, payment, currency, buyer, subcategory, description...">
            </div>
        </div>
    </div>

    <!-- Credits Packs (lead_id null) -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg ring-1 ring-gray-200 dark:ring-gray-700">
        <div class="flex items-center justify-between px-4 md:px-6 py-4 border-b dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('transactions.credit_purchases') }}</h3>
            <div class="flex items-center gap-3">
                <label class="text-sm text-gray-600 dark:text-gray-300">{{ __('transactions.rows') }}:</label>
                <select wire:model.live="creditsPerPage"
                        class="p-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm">
                    <option>10</option>
                    <option>20</option>
                    <option>50</option>
                </select>
            </div>
        </div>

        <!-- Mobile cards -->
        <div class="grid grid-cols-2 gap-3 p-4 md:hidden">
            @forelse($credits as $row)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-900 dark:text-gray-100">
                            {{ \Illuminate\Support\Carbon::parse($row->purchased_at)->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div>
                            <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $row->product_type }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $row->payment_type }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div>
                            <div class="mt-1">
                                <span
                                    class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ $row->price }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $row->currency }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-1 sm:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-6 text-center">
                    <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">No credit pack purchases.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full text-sm align-middle">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th wire:click="setCreditsSortBy('purchased_at')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                            {{ __('transactions.date') }}
                        </th>
                        <th wire:click="setCreditsSortBy('product_type')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                            {{ __('transactions.credit_pack') }}
                        </th>
                        <th wire:click="setCreditsSortBy('payment_type')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                            {{ __('transactions.payment_type') }}
                        </th>
                        <th wire:click="setCreditsSortBy('price')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                            {{ __('transactions.price') }}
                        </th>
                        <th wire:click="setCreditsSortBy('currency')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                            {{ __('transactions.currency') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($credits as $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300 text-center">
                                {{ \Illuminate\Support\Carbon::parse($row->purchased_at)->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300 text-center">{{ $row->product_type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300 text-center">{{ $row->payment_type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ $row->price }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-700 dark:text-gray-300">{{ $row->currency }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 px-6">
                                <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">No credit pack purchases.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($credits->hasPages())
            <div class="px-4 md:px-6 py-4">{{ $credits->links() }}</div>
        @endif
    </div>

    <!-- Leads Purchases (lead_id not null) -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg ring-1 ring-gray-200 dark:ring-gray-700">
        <div class="flex items-center justify-between px-4 md:px-6 py-4 border-b dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('transactions.lead_purchases') }}</h3>
            <div class="flex items-center gap-3">
                <label class="text-sm text-gray-600 dark:text-gray-300">{{ __('transactions.rows') }}:</label>
                <select wire:model.live="leadsPerPage"
                        class="p-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm">
                    <option>10</option>
                    <option>20</option>
                    <option>50</option>
                </select>
            </div>
        </div>

        <!-- Mobile cards -->
        <div class="grid grid-cols-1 gap-3 p-4 md:hidden">
            @forelse($leadPurchases as $row)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-900 dark:text-gray-100">
                            {{ \Illuminate\Support\Carbon::parse($row->purchased_at)->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('transactions.demand') }}
                        </div>
                        <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $row->lead->buyer->name }}
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('transactions.demand') }}
                        </div>
                        <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                            {{ $row->lead->getSubcategoriesNames() }}
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('transactions.description') }}
                        </div>
                        <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                            @php $descs = $row->lead->getDemandsDescriptions(); @endphp
                            @if(!empty($descs))
                                <div class="space-y-1">
                                    @foreach($descs as $desc)
                                        <div class="line-clamp-2">{{ $desc }}</div>
                                    @endforeach
                                </div>
                            @else
                                —
                            @endif
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div>
                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                                {{ __('transactions.payment_type') }}
                            </div>
                            <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $row->payment_type }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                                {{ __('transactions.price') }}
                            </div>
                            <div class="mt-1">
                                <span
                                    class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ $row->price }} {{ $row->currency }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-1 sm:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-6 text-center">
                    <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">No lead purchases.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full text-sm align-middle">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th wire:click="setLeadsSortBy('purchased_at')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                            {{ __('transactions.date') }}
                        </th>
                        <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Lead</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('transactions.demand') }}</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('transactions.description') }}</th>
                        <th wire:click="setLeadsSortBy('payment_type')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                            {{ __('transactions.payment_type') }}
                        </th>
                        <th wire:click="setLeadsSortBy('price')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                            {{ __('transactions.price') }}
                        </th>
                        <th wire:click="setLeadsSortBy('currency')"
                            class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                            {{ __('transactions.currency') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($leadPurchases as $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                {{ \Illuminate\Support\Carbon::parse($row->purchased_at)->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                {{ $row->lead->buyer->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                {{ $row->lead->getSubcategoriesNames() }}
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                @php $descs = $row->lead->getDemandsDescriptions(); @endphp
                                @if(!empty($descs))
                                    <div class="space-y-1">
                                        @foreach($descs as $desc)
                                            <div class="line-clamp-2">{{ $desc }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">{{ $row->payment_type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ $row->price }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-700 dark:text-gray-300">{{ $row->currency }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 px-6">
                                <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">No lead purchases.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leadPurchases->hasPages())
            <div class="px-4 md:px-6 py-4">{{ $leadPurchases->links() }}</div>
        @endif
    </div>

</div>
