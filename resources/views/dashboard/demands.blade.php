<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('demand.my_demands') }}</h1>
            <img class="w-full h-auto object-cover" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/demand.webp" alt="my products and services image">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('company.add_details', ['entity' => App::isLocale('ro') ? 'cereri' : 'demands']) }}</p>
    @else
        <a href="{{ route('demands.index') }}">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('demand.my_demands') }}</h1>
            <img class="w-full h-auto object-cover" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/demand.webp" alt="my products and services image">
        </a>
    @endif
</div>
