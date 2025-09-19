<div class="py-10">
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="mb-6 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-2xl flex items-center justify-between shadow"
            style="min-height:3rem;"
            role="alert"
        >
            <span class="font-semibold">
                {{ session('success') }}
            </span>
            <button
                @click="show = false"
                class="ml-4 text-green-700 hover:text-green-900 rounded-full focus:outline-none"
                aria-label="Dismiss"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header and Search/Filter section is unchanged and works for both roles -->
        <header class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">User Management</h1>
            <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Search, filter, and manage all users.</p>
        </header>

        <div
            class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700">
            <div class="md:col-span-1">
                <div class="flex space-x-2">
                    <button wire:click="$set('role', 'seller')"
                            class="{{ $role === 'seller' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }} w-full font-semibold py-2 px-4 rounded-lg transition-colors duration-200 ease-in-out hover:bg-blue-500 hover:text-white">
                        Suppliers
                    </button>
                    <button wire:click="$set('role', 'buyer')"
                            class="{{ $role === 'buyer' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }} w-full font-semibold py-2 px-4 rounded-lg transition-colors duration-200 ease-in-out hover:bg-blue-500 hover:text-white">
                        Clients
                    </button>
                </div>
            </div>
            <div class="md:col-span-2">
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
                           class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                           placeholder="Search by name, email, or company...">
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-x-auto ring-1 ring-gray-200 dark:ring-gray-700">
            @if($role === 'seller')
                <!-- =================================================== -->
                <!-- SELLER TABLE -->
                <!-- =================================================== -->
                <table class="min-w-full text-sm align-middle">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th wire:click="setSortBy('first_name')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">Contact
                            </th>
                            <th wire:click="setSortBy('company_name')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">Company
                            </th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Phone</th>
                            <th wire:click="setSortBy('offerings_count')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-center">Offerings
                            </th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">Unlocked Leads</th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">Credits</th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10"><img
                                                class="h-10 w-10 rounded-full object-cover"
                                                src="{{ $user->getMedia('avatars')->first()?->getUrl() ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->getFullName()) . '&color=7F9CF5&background=EBF4FF' }}"
                                                alt="{{ $user->getFullName() }}"></div>
                                        <div class="ml-4">
                                            <div
                                                class="font-medium text-gray-900 dark:text-white">{{ $user->getFullName() }}</div>
                                            <div class="text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">{{ $user->company->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">@if($user->company && $user->company->phone)
                                        <a href="tel:{{ $user->company->phone }}"
                                           class="text-blue-500 font-semibold hover:underline">{{ $user->company->phone }}</a>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">-</span>
                                    @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center"><span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->offerings_count > 0 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200' }}">{{ $user->offerings_count }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">@if($user->company && $user->company->leads->count() > 0)
                                        @php $unlockedCount = $user->company->unlockedLeads()->count(); $totalCount = $user->company->leads->count(); $bgColour = 'bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-100'; if ($unlockedCount > 0) { $ratio = $unlockedCount / $totalCount; if ($ratio >= 1) { $bgColour = 'bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100'; } elseif ($ratio > 0.5) { $bgColour = 'bg-yellow-100 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-100'; } } @endphp
                                        <a href="{{ route('leads-per-seller.locked.index', ['company' => $user->company]) }}"
                                           class="inline-block font-bold px-2.5 py-1 rounded-lg {{ $bgColour }} text-xs">{{ sprintf('%d / %d', $unlockedCount, $totalCount) }}</a>
                                    @else
                                        <span
                                            class="inline-block font-bold px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-xs text-gray-500">0 / 0</span>
                                    @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center"><span
                                        class="inline-block font-semibold rounded-lg bg-gray-100 dark:bg-gray-700 px-3 py-1 text-xs text-gray-600 dark:text-gray-300">{{ $user->company->credits ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-2">
                                        <form action="{{ route('impersonate.start', ['user' => $user]) }}"
                                              method="POST">@csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700 transition-colors font-semibold rounded-lg text-xs px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                                <span>Login as</span></button>
                                        </form>
                                        @if($user->billingProfile)
                                            <button
                                                wire:click="openBillingProfileModal({{ $user->id }})"
                                                type="button"
                                                class="inline-flex items-center gap-2 text-white bg-green-600 hover:bg-green-700 transition-colors font-semibold rounded-lg text-xs px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400 dark:focus:ring-green-600 shadow-sm"
                                                title="Update Billing Profile">
                                                ✍🏼
                                                <span>Update Billing Profile</span>
                                            </button>
                                            <button
                                                wire:click="openInvoiceModal({{ $user->id }})"
                                                type="button"
                                                class="p-2 text-indigo-500 bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-800 dark:text-indigo-200 dark:hover:bg-indigo-700 rounded-lg"
                                                title="Create Invoice">
                                                📄
                                            </button>
                                        @else
                                            <button
                                                wire:click="openBillingProfileModal({{ $user->id }})"
                                                type="button"
                                                class="inline-flex items-center gap-2 text-white bg-yellow-600 hover:bg-yellow-700 transition-colors font-semibold rounded-lg text-xs px-4 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-600 shadow-sm"
                                                title="Create Billing Profile">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M12 4v16m8-8H4" />
                                                </svg>
                                                <span>Create Billing Profile</span>
                                            </button>
                                        @endif

                                        @if($user->company)
                                            <button wire:click="openAddCreditsModal({{ $user->id }})" type="button"
                                                    class="p-2 text-green-500 bg-green-100 hover:bg-green-200 dark:bg-green-800 dark:text-green-200 dark:hover:bg-green-700 rounded-lg"
                                                    title="Add Credits">💰
                                            </button>
                                            <a href="{{ route('admin.users.credits-history', ['user' => $user->id]) }}"
                                               class="p-2 text-amber-600 bg-amber-100 hover:bg-amber-200 dark:bg-amber-800 dark:text-amber-200 dark:hover:bg-amber-700 rounded-lg"
                                               title="Credits History">
                                                🧾
                                            </a>
                                            <a href="{{ route('admin.users.transactions-history', ['user' => $user->id]) }}"
                                               class="p-2 text-amber-600 bg-amber-100 hover:bg-amber-200 dark:bg-amber-800 dark:text-amber-200 dark:hover:bg-amber-700 rounded-lg"
                                               title="Transactions History">
                                                💳
                                            </a>
                                        @endif

                                        <button wire:click="openDeleteModal({{ $user->id }})" type="button"
                                                class="p-2 text-red-500 bg-red-100 hover:bg-red-200 dark:bg-red-800 dark:text-red-200 dark:hover:bg-red-700 rounded-lg"
                                                title="Delete User">🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 px-6"><p
                                        class="text-lg font-semibold text-gray-400 dark:text-gray-500">No suppliers found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <!-- =================================================== -->
                <!-- BUYER TABLE -->
                <!-- =================================================== -->
                <table class="min-w-full text-sm align-middle">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th wire:click="setSortBy('company_name')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">Company
                            </th>
                            <th wire:click="setSortBy('first_name')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600">Contact
                            </th>
                            <th wire:click="setSortBy('demands_count')"
                                class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 text-center">Demands
                            </th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Address</th>
                            <th class="px-6 py-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->company)
                                        <a href="{{ route('admin.demands.index', ['companyId' => $user->company->id]) }}"
                                           class="font-medium text-blue-600 dark:text-blue-400 hover:underline">{{ $user->company->name }}</a>
                                    @else
                                        <span class="text-gray-500">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="font-medium text-gray-900 dark:text-white">{{ $user->getFullName() }}</div>
                                    <div class="text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->demands_count > 0 ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200' }}">
                                        {{ $user->demands_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    @if($user->company?->address)
                                        <div>{{ $user->company->address->address }}</div>
                                        <div>{{ $user->company->address->city }}, {{ $user->company->address->state }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-2">
                                        <form action="{{ route('impersonate.start', ['user' => $user]) }}"
                                              method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700 transition-colors font-semibold rounded-lg text-xs px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                                <span>Login as</span>
                                            </button>
                                        </form>
                                        <button wire:click="openDeleteModal({{ $user->id }})" type="button"
                                                class="p-2 text-red-500 bg-red-100 hover:bg-red-200 dark:bg-red-800 dark:text-red-200 dark:hover:bg-red-700 rounded-lg"
                                                title="Delete User">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 px-6"><p
                                        class="text-lg font-semibold text-gray-400 dark:text-gray-500">No clients found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @if ($users->hasPages())
            <div class="mt-8">{{ $users->links() }}</div>
        @endif
    </div>

    @if($managingCreditsFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true" wire:click="closeModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add Credits to {{ $managingCreditsFor->company->name }}</h3>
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
                            <div class="mb-6">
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

    <!-- Delete User Modal (Used for both roles) -->
    @if($confirmingDeletionFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true" wire:click="closeModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                            Are you sure you want to delete {{ $confirmingDeletionFor->getFullName() }}?
                        </h3>
                        <form action="{{ route('admin.users.delete', ['id' => $confirmingDeletionFor->id]) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <!-- ✅ Add this hidden input to remember the tab -->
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
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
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
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $billingProfileFor->billingProfile ? 'Update' : 'Create' }} Billing Profile for {{ $billingProfileFor->company->name ?? $billingProfileFor->getFullName() }}
                        </h3>

                        <button type="button" wire:click="closeBillingProfileModal"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="w-3 h-3" aria-hidden="true" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m1 1 6 6m0 0l6 6M7 7l6-6M7 7l-6 6" />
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
