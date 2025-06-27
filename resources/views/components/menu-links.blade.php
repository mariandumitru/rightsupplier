<div class="flex items-center">
    <a href="{{ $isAdmin ? route('admin.index') : ($authenticated ? route('pages.dashboard') : route('pages.home')) }}"
       class="flex-shrink-0">
        <img src="{{ url('images/logo.png') }}" class="h-10 md:h-16 w-auto" alt="RightSupplier Logo" />
    </a>
    <div class="hidden md:block">
        <div class="ml-10 flex items-baseline space-x-4">
            <a href="{{ route('categories.index') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm md:text-lg font-medium">{{ __('nav.categories') }}</a>
            <a href="{{ route('pages.credits') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm md:text-lg font-medium">{{ __('nav.buy_credits') }}</a>
            <a href="{{ route('pricing') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm md:text-lg font-medium">{{ __('nav.lead_cost') }}</a>
            <a href="{{ route('how_it_works.buyers') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm md:text-lg font-medium">{{ __('nav.how_it_works') }}</a>
            <a href="{{ route('contact') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm md:text-lg font-medium">{{ __('nav.contact') }}</a>
        </div>
    </div>
</div>
