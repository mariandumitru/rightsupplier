@props(['users'])

<table class="min-w-full align-middle text-[11px] sm:text-xs md:text-sm">
    <thead class="bg-gray-50 dark:bg-gray-700 text-[10px] sm:text-xs">
        <tr>
            <th wire:click="setSortBy('first_name')"
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-left">
                Contact
            </th>
            <th wire:click="setSortBy('company_name')"
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-left">
                Company
            </th>
            <th
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-left">
                Phone
            </th>
            <th wire:click="setSortBy('offerings_count')"
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-center">
                Offerings
            </th>
            <th
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">
                Unlocked Leads
            </th>
            <th
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">
                Credits
            </th>
            <th
                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">
                Actions
            </th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($users as $user)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                {{-- Contact --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap">
                    <div class="flex items-center min-w-0">
                        <img class="h-7 w-7 sm:h-8 sm:w-8 md:h-10 md:w-10 rounded-full object-cover flex-shrink-0"
                             src="{{ $user->getMedia('avatars')->first()?->getUrl() ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->getFullName()) . '&color=7F9CF5&background=EBF4FF' }}"
                             alt="{{ $user->getFullName() }}">
                        <div class="ml-2 sm:ml-3 min-w-0">
                            <div
                                class="font-medium text-gray-900 dark:text-white truncate max-w-[120px] sm:max-w-[160px] md:max-w-none">
                                {{ $user->getFullName() }}
                            </div>
                            <div
                                class="text-gray-500 dark:text-gray-400 truncate max-w-[140px] sm:max-w-[200px] md:max-w-none">
                                {{ $user->email }}
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Company --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-gray-700 dark:text-gray-300">
                    <span class="truncate block max-w-[140px] sm:max-w-[200px] md:max-w-none">
                        {{ $user->company->name ?? 'N/A' }}
                    </span>
                </td>

                {{-- Phone --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap">
                    @if($user->company && $user->company->phone)
                        <a href="tel:{{ $user->company->phone }}"
                           class="text-blue-600 dark:text-blue-400 font-semibold hover:underline truncate inline-block max-w-[120px] sm:max-w-[160px] md:max-w-none">
                            {{ $user->company->phone }}
                        </a>
                    @else
                        <span class="text-gray-400 dark:text-gray-500">-</span>
                    @endif
                </td>

                {{-- Offerings --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                    <span
                        class="px-2 py-0.5 inline-flex text-[10px] sm:text-xs leading-5 font-semibold rounded-full {{ $user->offerings_count > 0 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200' }}">
                        {{ $user->offerings_count }}
                    </span>
                </td>

                {{-- Unlocked Leads --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                    @if($user->company && $user->company->leads->count() > 0)
                        @php
                            $unlockedCount = $user->company->unlockedLeads()->count();
                            $totalCount = $user->company->leads->count();
                            $bgColour = 'bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-100';
                            if ($unlockedCount > 0) {
                                $ratio = $unlockedCount / $totalCount;
                                if ($ratio >= 1) { $bgColour = 'bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100'; }
                                elseif ($ratio > 0.5) { $bgColour = 'bg-yellow-100 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-100'; }
                            }
                        @endphp
                        <a href="{{ route('leads-per-seller.locked.index', ['company' => $user->company]) }}"
                           class="inline-block font-bold px-2.5 py-1 rounded-lg {{ $bgColour }} text-[10px] sm:text-xs">
                            {{ sprintf('%d / %d', $unlockedCount, $totalCount) }}
                        </a>
                    @else
                        <span
                            class="inline-block font-bold px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-[10px] sm:text-xs text-gray-500">0 / 0</span>
                    @endif
                </td>

                {{-- Credits --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                    <span
                        class="inline-block font-semibold rounded-lg bg-gray-100 dark:bg-gray-700 px-2.5 py-1 text-[10px] sm:text-xs text-gray-600 dark:text-gray-300">
                        {{ $user->company->credits ?? 0 }}
                    </span>
                </td>

                {{-- Actions (Flowbite dropdown) --}}
                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                    <div class="inline-block text-left">
                        <button id="dropdownActions-{{ $user->id }}"
                                data-dropdown-toggle="dropdownActionsMenu-{{ $user->id }}"
                                class="text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 font-medium rounded-lg text-[11px] sm:text-xs md:text-sm px-3 py-1.5 inline-flex items-center"
                                type="button">
                            Actions
                            <svg class="w-2.5 h-2.5 ms-2" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round"
                                      stroke-linejoin="round" stroke-width="2"
                                      d="m1 1 4 4 4-4" />
                            </svg>
                        </button>

                        <div id="dropdownActionsMenu-{{ $user->id }}"
                             class="z-20 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700">
                            <ul class="py-2 text-xs sm:text-sm text-gray-700 dark:text-gray-200"
                                aria-labelledby="dropdownActions-{{ $user->id }}">

                                <li>
                                    <form action="{{ route('impersonate.start', ['user' => $user]) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            🔐 Login as
                                        </button>
                                    </form>
                                </li>

                                @if($user->billingProfile)
                                    <li>
                                        <button type="button" wire:click="openBillingProfileModal({{ $user->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            ✍🏼 Update Billing
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" wire:click="openInvoiceModal({{ $user->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            📄 Create Invoice
                                        </button>
                                    </li>
                                @else
                                    <li>
                                        <button type="button" wire:click="openBillingProfileModal({{ $user->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            ➕ Create Billing
                                        </button>
                                    </li>
                                @endif

                                @if($user->company)
                                    <li>
                                        <button type="button" wire:click="openAddCreditsModal({{ $user->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            💰 Add Credits
                                        </button>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.users.credits-history', ['user' => $user->id]) }}"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            🧾 Credits History
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.users.transactions-history', ['user' => $user->id]) }}"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                            💳 Transactions
                                        </a>
                                    </li>
                                @endif

                                <li>
                                    <button type="button" wire:click="openDeleteModal({{ $user->id }})"
                                            class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                        🗑️ Delete
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="7" class="text-center py-10 md:py-12 px-4 md:px-6">
                    <p class="text-base md:text-lg font-semibold text-gray-400 dark:text-gray-500">
                        No suppliers found.
                    </p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
