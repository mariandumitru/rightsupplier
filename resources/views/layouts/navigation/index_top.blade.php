<nav class="bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-700 p-5">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left: Logo -->
            <div class="flex items-center">
                <a href="/" class="flex-shrink-0 text-xl font-bold text-gray-800 dark:text-white">
                    @include('layouts.logo')
                </a>
            </div>

            <!-- Center: Desktop Navigation -->
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('pages.credits') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">
                    {{ __('nav.buy_credits') }}
                </a>
                <a href="{{ route('pricing') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">
                    {{ __('nav.lead_cost') }}
                </a>
                <a href="{{ route('how_it_works') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">
                    {{ __('nav.how_it_works') }}
                </a>
                <a href="{{ route('contact') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">
                    {{ __('nav.contact') }}
                </a>
            </div>

            <!-- Right: Icons + Burger -->
            <div class="flex items-center space-x-4 md:order-2">
                <!-- Search (desktop only) -->
                <div class="hidden sm:block">
                    <input type="text" placeholder="Search..."
                           class="w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
                </div>

                @auth
                    <livewire:notification-icon />
                @endauth

                <div class="hidden md:flex items-center space-x-4">
                    @include('components.language-switcher')
                    @include('components.user-menu')
                </div>

                <!-- Burger Button (mobile only) -->
                <button data-drawer-target="rightsupplier-mobile-drawer"
                        data-drawer-show="rightsupplier-mobile-drawer"
                        aria-controls="rightsupplier-mobile-drawer"
                        class="md:hidden p-2 text-gray-600 dark:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer (opens from the right) -->
    <div id="rightsupplier-mobile-drawer"
         class="fixed top-0 right-0 z-50 w-80 h-screen p-4 overflow-y-auto bg-white dark:bg-gray-900 transform translate-x-full transition-transform duration-300"
         tabindex="-1" aria-labelledby="drawer-label">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <a href="/" class="text-xl font-semibold dark:text-white">
                @include('layouts.logo')
            </a>
            <button type="button"
                    data-drawer-hide="rightsupplier-mobile-drawer"
                    aria-controls="rightsupplier-mobile-drawer"
                    class="text-gray-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Authenticated User Info -->
        @auth
            <div class="mb-4">
                @include('components.user-menu')
            </div>
        @endauth

        <!-- Navigation Links -->
        <nav class="space-y-1 text-gray-700 dark:text-gray-200">
            <a href="{{ route('pages.credits') }}"
               class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 dark:hover:bg-gray-800">
                {{ __('nav.buy_credits') }}
            </a>
            <a href="{{ route('pricing') }}"
               class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 dark:hover:bg-gray-800">
                {{ __('nav.lead_cost') }}
            </a>
            <a href="{{ route('how_it_works') }}"
               class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 dark:hover:bg-gray-800">
                {{ __('nav.how_it_works') }}
            </a>
            <a href="{{ route('contact') }}"
               class="block px-3 py-2 rounded-md text-base font-medium hover:bg-gray-100 dark:hover:bg-gray-800">
                {{ __('nav.contact') }}
            </a>
        </nav>

        <!-- Language Switcher -->
        <div class="mt-6">
            @include('components.language-switcher')
        </div>
    </div>
</nav>
