<nav class="bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-700">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left: Logo -->
            <div class="flex items-center">
                <a href="/" class="flex-shrink-0 text-xl font-bold text-gray-800 dark:text-white">@include('layouts.logo')</a>
            </div>

            <!-- Center: Nav Links (hidden on mobile) -->
            <div class="hidden md:flex space-x-4">
                <a href="#" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">Home</a>
                <a href="#"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">Features</a>
                <a href="#"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">Pricing</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">About</a>
                <a href="#"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-white">Contact</a>
            </div>

            <!-- Right: Search, Icons -->
            <div class="flex items-center space-x-4 md:order-2">
                <!-- Search -->
                <div class="hidden sm:block">
                    <input type="text" placeholder="Search..."
                           class="w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
                </div>

                @if(Auth::check())
                    <livewire:notification-icon />
                @endif

                <!-- User Menu -->
                @include('components.user-menu')

                <!-- Language Switcher -->
                @include('components.language-switcher')

                <!-- Mobile menu toggle (button is defined in your mobile-dropdown-menu) -->
                @include('components.mobile-dropdown-menu')
            </div>
        </div>
    </div>

    <!-- Mobile Menu Content -->
    <div class="hidden md:hidden" id="mobile-menu-2">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="#"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">Home</a>
            <a href="#"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">Features</a>
            <a href="#"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">Pricing</a>
            <a href="#"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">About</a>
            <a href="#"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">Contact</a>
        </div>
    </div>
</nav>
