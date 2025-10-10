<div class="py-10">
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 md:px-6 md:py-4 rounded-2xl flex items-center justify-between shadow"
            style="min-height:3rem;"
            role="alert"
        >
            <span class="font-semibold text-sm md:text-base">
                {{ session('success') }}
            </span>
            <button
                @click="show = false"
                class="ml-3 text-green-700 hover:text-green-900 rounded-full focus:outline-none"
                aria-label="Dismiss"
            >
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div class="max-w-screen-2xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8">
        <header class="mb-6 md:mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                Payment Restrictions
            </h1>
            <p class="mt-1 text-sm md:text-lg text-gray-500 dark:text-gray-400">
                Enable or disable payment methods per product type.
            </p>
        </header>

        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-3 mb-4 md:mb-6">
            <div class="flex gap-2 md:gap-3">
                <button wire:click="enableAllFor('Credits')"
                        class="px-3 md:px-4 py-2 rounded-lg text-sm font-semibold bg-green-600 text-white hover:bg-green-700">
                    Enable all for Credits
                </button>
                <button wire:click="enableAllFor('Lead')"
                        class="px-3 md:px-4 py-2 rounded-lg text-sm font-semibold bg-green-600 text-white hover:bg-green-700">
                    Enable all for Lead
                </button>
            </div>
            <div class="flex gap-2 md:gap-3 md:ml-auto">
                <button wire:click="disableAllFor('Credits')"
                        class="px-3 md:px-4 py-2 rounded-lg text-sm font-semibold bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600">
                    Disable all for Credits
                </button>
                <button wire:click="disableAllFor('Lead')"
                        class="px-3 md:px-4 py-2 rounded-lg text-sm font-semibold bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600">
                    Disable all for Lead
                </button>
                <button wire:click="resetDefaults"
                        class="px-3 md:px-4 py-2 rounded-lg text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700">
                    Reset to defaults
                </button>
            </div>
        </div>

        <div class="mb-3 text-xs md:text-sm text-gray-500 dark:text-gray-400">
            <span class="font-semibold">Legend:</span> ON = Allowed, OFF = Blocked
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-x-auto ring-1 ring-gray-200 dark:ring-gray-700">
            <table class="min-w-full align-middle text-[11px] sm:text-xs md:text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700 text-[10px] sm:text-xs sticky top-0 z-10">
                    <tr>
                        <th class="px-4 md:px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-left">
                            Payment method
                        </th>
                        @foreach($this->products as $product)
                            <th class="px-4 md:px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">
                                {{ $product }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($this->methods as $method)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                            <td class="px-4 md:px-6 py-3 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                                {{ $this->prettyMethod($method) }}
                            </td>

                            @foreach($this->products as $product)
                                @php $key = $method . '|' . $product; @endphp
                                <td class="px-4 md:px-6 py-3 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <label class="relative inline-flex items-center cursor-pointer select-none">
                                            <input
                                                type="checkbox"
                                                class="sr-only peer"
                                                @disabled($loadingKey === $key)
                                                @checked($matrix[$key] ?? true)
                                                wire:click="toggle('{{ $method }}','{{ $product }}')"
                                                aria-label="Toggle {{ $this->prettyMethod($method) }} for {{ $product }}"
                                            >
                                            <div
                                                class="w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:bg-green-500 transition relative">
                                                <span
                                                    class="absolute top-0.5 left-0.5 w-5 h-5 bg-white dark:bg-gray-200 rounded-full transition-transform
                                                           peer-checked:translate-x-5"></span>
                                            </div>
                                        </label>

                                        @if($loadingKey === $key)
                                            <svg class="animate-spin h-4 w-4 text-gray-400" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4" fill="none" />
                                                <path class="opacity-75" fill="currentColor"
                                                      d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                                            </svg>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    @if(empty($this->methods))
                        <tr>
                            <td colspan="{{ 1 + count($this->products) }}"
                                class="text-center py-10 md:py-12 px-4 md:px-6">
                                <p class="text-base md:text-lg font-semibold text-gray-400 dark:text-gray-500">
                                    No payment methods found.
                                </p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
