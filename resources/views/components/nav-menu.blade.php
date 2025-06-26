<nav x-data="{ open: false, dropdownOpen: false }"
     class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <x-menu-links />

            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <x-language-switcher />
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">{{ __('auth.login') }}</a>
                    <a href="{{ route('register') }}"
                       class="text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 px-4 py-2 rounded-lg">{{ __('auth.register') }}</a>
                @endguest

                @auth
                    @if($showSearchBar)
                        <x-search-bar />
                    @endif

                    <livewire:notification-icon class="mr-1" />

                    <x-dropdown-menu />
                @endauth
            </div>

            <div class="-mr-2 flex items-center md:hidden">
                @auth
                    <livewire:notification-icon />
                @endauth
                <button @click="open = ! open" type="button"
                        class="bg-white dark:bg-gray-900 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 dark:focus:ring-offset-gray-800 focus:ring-indigo-500"
                        aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': open, 'block': !open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg :class="{'hidden': !open, 'block': open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-transition class="md:hidden" id="mobile-menu" style="display: none;">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('categories.index') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.categories') }}</a>
            <a href="{{ route('pages.credits') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.buy_credits') }}</a>
            <a href="{{ route('pricing') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.lead_cost') }}</a>
            <a href="{{ route('how_it_works.buyers') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.how_it_works') }}</a>
            <a href="{{ route('contact') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.contact') }}</a>
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-gray-700">
            @guest
                <div class="px-2 space-y-2">
                    <a href="{{ route('login') }}"
                       class="block w-full text-left text-base font-medium text-gray-500 hover:text-gray-800 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800 px-3 py-2 rounded-md">{{ __('auth.login') }}</a>
                    <a href="{{ route('register') }}"
                       class="block w-full text-left text-base font-medium text-gray-500 hover:text-gray-800 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800 px-3 py-2 rounded-md">{{ __('auth.register') }}</a>
                    <div class="px-3 pt-2">
                        <x-language-switcher />
                    </div>
                </div>
            @endguest

            @auth
                <x-auth-dropdown-menu />
            @endauth
        </div>
    </div>
</nav>
