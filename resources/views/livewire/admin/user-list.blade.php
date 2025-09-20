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
        <!-- Header -->
        <header class="mb-6 md:mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">User Management</h1>
            <p class="mt-1 text-sm md:text-lg text-gray-500 dark:text-gray-400">Search, filter, and manage all users.</p>
        </header>

        <!-- Filters -->
        <div
            class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4 mb-4 md:mb-6 p-3 md:p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700">
            <div class="md:col-span-1">
                <div class="flex gap-2">
                    <button wire:click="$set('role', 'seller')"
                            class="{{ $role === 'seller' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }} w-full font-semibold py-2 px-3 md:px-4 rounded-lg text-sm md:text-base transition-colors hover:bg-blue-500 hover:text-white">
                        Suppliers
                    </button>
                    <button wire:click="$set('role', 'buyer')"
                            class="{{ $role === 'buyer' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }} w-full font-semibold py-2 px-3 md:px-4 rounded-lg text-sm md:text-base transition-colors hover:bg-blue-500 hover:text-white">
                        Clients
                    </button>
                </div>
            </div>
            <div class="md:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-500 dark:text-gray-400" aria-hidden="true"
                             fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="search" wire:model.live.debounce.300ms="search"
                           class="block w-full p-2.5 md:p-3 pl-9 md:pl-10 text-sm md:text-base text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                           placeholder="Search by name, email, or company...">
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-x-auto ring-1 ring-gray-200 dark:ring-gray-700">
            @if($role === 'seller')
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
                                        <img
                                            class="h-7 w-7 sm:h-8 sm:w-8 md:h-10 md:w-10 rounded-full object-cover flex-shrink-0"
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
                                                    <form action="{{ route('impersonate.start', ['user' => $user]) }}"
                                                          method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            🔐 Login as
                                                        </button>
                                                    </form>
                                                </li>

                                                @if($user->billingProfile)
                                                    <li>
                                                        <button type="button"
                                                                wire:click="openBillingProfileModal({{ $user->id }})"
                                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            ✍🏼 Update Billing
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button"
                                                                wire:click="openInvoiceModal({{ $user->id }})"
                                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            📄 Create Invoice
                                                        </button>
                                                    </li>
                                                @else
                                                    <li>
                                                        <button type="button"
                                                                wire:click="openBillingProfileModal({{ $user->id }})"
                                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            ➕ Create Billing
                                                        </button>
                                                    </li>
                                                @endif

                                                @if($user->company)
                                                    <li>
                                                        <button type="button"
                                                                wire:click="openAddCreditsModal({{ $user->id }})"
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

            @else
                <!-- ================= BUYERS ================= -->
                <table class="min-w-full align-middle text-[11px] sm:text-xs md:text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-[10px] sm:text-xs">
                        <tr>
                            <th wire:click="setSortBy('company_name')"
                                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-left">
                                Company
                            </th>
                            <th wire:click="setSortBy('first_name')"
                                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-left">
                                Contact
                            </th>
                            <th wire:click="setSortBy('first_name')"
                                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-left">
                                Phone
                            </th>
                            <th wire:click="setSortBy('demands_count')"
                                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-center">
                                Demands
                            </th>
                            <th
                                class="px-2 md:px-4 lg:px-6 py-2 md:py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-left">
                                Address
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
                                {{-- Company --}}
                                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap">
                                    @if($user->company)
                                        <a href="{{ route('admin.demands.index', ['companyId' => $user->company->id]) }}"
                                           class="font-medium text-blue-600 dark:text-blue-400 hover:underline truncate inline-block max-w-[150px] sm:max-w-[220px] md:max-w-none">
                                            {{ $user->company->name }}
                                        </a>
                                    @else
                                        <span class="text-gray-500">N/A</span>
                                    @endif
                                </td>

                                {{-- Contact --}}
                                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap">
                                    <div
                                        class="font-medium text-gray-900 dark:text-white truncate max-w-[150px] sm:max-w-[220px] md:max-w-none">
                                        {{ $user->getFullName() }}
                                    </div>
                                    <div
                                        class="text-gray-500 dark:text-gray-400 truncate max-w-[170px] sm:max-w-[240px] md:max-w-none">
                                        {{ $user->email }}
                                    </div>
                                </td>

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

                                {{-- Demands --}}
                                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                                    <span
                                        class="px-2 py-0.5 inline-flex text-[10px] sm:text-xs leading-5 font-semibold rounded-full {{ $user->demands_count > 0 ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200' }}">
                                        {{ $user->demands_count }}
                                    </span>
                                </td>

                                {{-- Address --}}
                                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    @if($user->company?->address)
                                        <div class="truncate max-w-[170px] sm:max-w-[260px] md:max-w-none">
                                            {{ $user->company->address->address }}
                                        </div>
                                        <div class="truncate max-w-[170px] sm:max-w-[260px] md:max-w-none">
                                            {{ $user->company->address->city }}, {{ $user->company->address->state }}
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- Actions (Alpine dropdown) --}}
                                <td class="px-2 md:px-4 lg:px-6 py-2 md:py-3 whitespace-nowrap text-center">
                                    <div x-data="{ open: false }" class="relative inline-block text-left">
                                        <button @click="open = !open"
                                                class="inline-flex items-center justify-center gap-1 md:gap-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 px-3 py-1.5 rounded-lg text-[11px] sm:text-xs md:text-sm font-medium">
                                            <span>Actions</span>
                                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" viewBox="0 0 20 20"
                                                 fill="currentColor">
                                                <path fill-rule="evenodd"
                                                      d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                                      clip-rule="evenodd" />
                                            </svg>
                                        </button>

                                        <!-- Menu -->
                                        <div
                                            x-cloak
                                            x-show="open"
                                            @click.outside="open = false"
                                            x-transition.opacity
                                            class="absolute right-0 mt-2 w-48 md:w-56 z-20 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg overflow-hidden"
                                        >
                                            <div class="py-1 text-xs md:text-sm">
                                                <form action="{{ route('impersonate.start', ['user' => $user]) }}"
                                                      method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="w-full text-left px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2">
                                                        🔐 <span>Login as</span>
                                                    </button>
                                                </form>

                                                <button type="button" wire:click="openDeleteModal({{ $user->id }})"
                                                        class="w-full text-left px-3 py-2 hover:bg-red-50 dark:hover:bg-red-900/30 text-red-600 dark:text-red-300 flex items-center gap-2">
                                                    🗑️ <span>Delete User</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 md:py-12 px-4 md:px-6">
                                    <p class="text-base md:text-lg font-semibold text-gray-400 dark:text-gray-500">
                                        No clients found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            @endif
        </div>

        @if ($users->hasPages())
            <div class="mt-6 md:mt-8">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- ===================== MODALS (unchanged) ===================== --}}

    @if($managingCreditsFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true" wire:click="closeModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white">Add Credits to {{ $managingCreditsFor->company->name }}</h3>
                        <button type="button" wire:click="closeModal"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <form action="{{ route('admin.users.add-credits') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="company_id" value="{{ $managingCreditsFor->company->id }}">
                            <div class="mb-4 md:mb-6">
                                <x-input-label for="amount" :value="__('Amount')" />
                                <x-text-input type="number" id="amount" name="amount" class="w-full" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>
                            <button type="submit"
                                    class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                {{ __('messages.confirm') }}
                            </button>
                            <button wire:click="closeModal" type="button"
                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                {{ __('messages.cancel') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($confirmingDeletionFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true" wire:click="closeModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-gray-400 w-10 h-10 md:w-12 md:h-12 dark:text-gray-200"
                             aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-4 md:mb-5 text-base md:text-lg font-normal text-gray-500 dark:text-gray-400">
                            Are you sure you want to delete {{ $confirmingDeletionFor->getFullName() }}?
                        </h3>
                        <form action="{{ route('admin.users.delete', ['id' => $confirmingDeletionFor->id]) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="active_role" value="{{ $role }}">

                            <button type="submit"
                                    class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                {{ __('messages.confirm') }}
                            </button>
                            <button wire:click="closeModal" type="button"
                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                {{ __('messages.cancel') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($invoiceFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true"
             wire:click="closeInvoiceModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white">
                            Create Invoice for {{ $invoiceFor->company->name ?? 'Supplier' }}
                        </h3>
                        <button type="button" wire:click="closeInvoiceModal"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="w-3 h-3" aria-hidden="true" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <form action="{{ route('invoice.call-oblio') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="billing_profile_id"
                                   value="{{ $invoiceFor->billingProfile->id ?? 0 }}">

                            <div>
                                <label for="product_type"
                                       class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Product Type
                                </label>
                                <select id="product_type" name="product_type" required
                                        class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                                    <option value="" disabled selected>Select product type…</option>
                                    @foreach($productTypes as $product)
                                        <option value="{{ $product->value }}">{{ $product->value }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="price"
                                       class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Price
                                </label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="price"
                                    id="price"
                                    required
                                    class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter price..."
                                >
                            </div>

                            <div>
                                <label for="currency"
                                       class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Currency
                                </label>
                                <select id="currency" name="currency" required
                                        class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                                    <option value="" disabled selected>Select currency…</option>
                                    @foreach($currencies as $label => $value)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button type="submit"
                                        class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 4v16m8-8H4" />
                                    </svg>
                                    Create Invoice
                                </button>
                                <button type="button" wire:click="closeInvoiceModal"
                                        class="ml-2 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($billingProfileFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true"
             wire:click="closeBillingProfileModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-xl">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $billingProfileFor->billingProfile ? 'Update' : 'Create' }} Billing Profile for {{ $billingProfileFor->company->name ?? $billingProfileFor->getFullName() }}
                        </h3>

                        <button type="button" wire:click="closeBillingProfileModal"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="w-3 h-3" aria-hidden="true" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-4 md:p-5 max-h-[80vh] overflow-y-auto">
                        <form
                            wire:submit.prevent="{{ $billingProfileFor->billingProfile ? 'updateBillingProfile' : 'saveBillingProfile' }}"
                            class="space-y-6">

                            @if(!$billingProfileAutofilled)
                                <div class="space-y-4">
                                    <div>
                                        <label for="vat_number"
                                               class="block text-sm font-semibold mb-2">VAT Number (CUI)</label>
                                        <input id="vat_number" type="text"
                                               wire:model.defer="billingProfileFields.vat_number"
                                               class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700" />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Company Name</label>
                                        <input type="text"
                                               class="w-full p-3 rounded-lg border bg-gray-100 dark:bg-gray-800"
                                               value="{{ $billingProfileFor->company->name ?? '' }}" disabled>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Legal Representative</label>
                                        <input type="text"
                                               class="w-full p-3 rounded-lg border bg-gray-100 dark:bg-gray-800"
                                               value="{{ $billingProfileFor->getFullName() }}" disabled>
                                    </div>
                                    <div class="flex justify-between mt-6 gap-2">
                                        <button type="button"
                                                class="inline-flex items-center px-6 py-2 bg-yellow-400 hover:bg-yellow-500 text-white font-semibold rounded-lg shadow-sm focus:outline-none"
                                                wire:click="autofillBillingProfile">
                                            Autofill from ANAF
                                        </button>
                                        <button type="button" wire:click="closeBillingProfileModal"
                                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($billingProfileFieldsOrder as [$field, $label])
                                        <div>
                                            <label for="billingProfileFields_{{ $field }}"
                                                   class="block text-sm font-semibold mb-2">{{ $label }}</label>
                                            <input id="billingProfileFields_{{ $field }}" type="text"
                                                   wire:model.defer="billingProfileFields.{{ $field }}"
                                                   class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700" />
                                        </div>
                                    @endforeach
                                </div>
                                <div class="flex justify-between mt-6 gap-2">
                                    <button type="submit"
                                            class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm focus:outline-none">
                                        Save
                                    </button>
                                    <button type="button" wire:click="closeBillingProfileModal"
                                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                        Cancel
                                    </button>
                                </div>
                            @endif

                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
