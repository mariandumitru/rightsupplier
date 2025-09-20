<div class="space-y-6">
    <!-- Search + Rows -->
    <div
        class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4 p-3 md:p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700">
        <div class="md:col-span-2 order-2 md:order-1 flex items-center md:block">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                    placeholder="Search ..."
                >
            </div>
        </div>
        <div class="md:col-span-1 order-1 md:order-2 flex items-center justify-between md:justify-end gap-2">
            <label class="text-sm text-gray-600 dark:text-gray-300">{{ __('Rows') }}</label>
            <select
                wire:model.live="perPage"
                class="p-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm"
            >
                <option>10</option>
                <option>20</option>
                <option>50</option>
            </select>
        </div>
    </div>

    <!-- Mobile cards (smaller than md) -->
    <div class="grid grid-cols-2 gap-3 md:hidden">
        @forelse($items as $row)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-4">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                        {{ __('credits_history.date') }}
                    </div>
                    <div class="text-sm text-gray-900 dark:text-gray-100">
                        {{ $row->created_at?->format('Y-m-d H:i') }}
                    </div>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-3">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('credits_history.amount') }}
                        </div>
                        <div class="mt-1">
                            <span
                                class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $row->amount >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $row->amount }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('credits_history.balance_after') }}
                        </div>
                        <div class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $row->balance_after }}
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                        {{ __('credits_history.reason') }}
                    </div>
                    <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                        {{ __('credits_history.' . $row->reason) }}
                    </div>
                </div>

                @if(!is_null($row->lead_id))
                    <div class="mt-3">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ __('credits_history.lead') }}
                        </div>
                        <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                            {{ $row->lead->buyer->name }}
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div
                class="col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow ring-1 ring-gray-200 dark:ring-gray-700 p-6 text-center">
                <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">
                    {{ __('No credit entries found.') }}
                </p>
            </div>
        @endforelse
    </div>

    <!-- Desktop table (md and up) -->
    <div
        class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-x-auto ring-1 ring-gray-200 dark:ring-gray-700">
        <table class="min-w-full text-sm align-middle">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th wire:click="setSortBy('created_at')"
                        class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">
                        {{ __('credits_history.date') }}
                    </th>
                    <th wire:click="setSortBy('amount')"
                        class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                        {{ __('credits_history.amount') }}
                    </th>
                    <th wire:click="setSortBy('balance_after')"
                        class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-right">
                        {{ __('credits_history.balance_after') }}
                    </th>
                    <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                        {{ __('credits_history.reason') }}
                    </th>
                    <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                        {{ __('credits_history.lead') }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($items as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">
                            {{ $row->created_at?->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span
                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $row->amount >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $row->amount }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-700 dark:text-gray-300">
                            {{ $row->balance_after }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300 text-center">
                            {{ __('credits_history.' . $row->reason) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($row->lead)
                                {{ $row->lead->buyer->name }}
                            @else
                                <span class="text-gray-400 dark:text-gray-500">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 px-6">
                            <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">
                                {{ __('No credit entries found.') }}
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div>{{ $items->links() }}</div>
    @endif
</div>
