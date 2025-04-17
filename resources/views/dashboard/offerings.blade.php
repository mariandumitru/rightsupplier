<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('dashboard.my_products_and_services') }}</h1>
        <img class="w-full h-auto object-cover"
             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/offer.webp"
             alt="my products and services image">
        <p class="md:block text-xs md:text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('dashboard.no_company_offerings') }}</p>
    @else
        <a href="{{ route('offerings.index') }}">
            <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('dashboard.my_products_and_services') }}</h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/offer.webp"
                 alt="my products and services image">
            <p class="md:block text-xs md:text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-2 px-2">
                <span class="font-bold">{{ __('dashboard.available') }}</span>: {{ $company->offerings->count() }}</p>
        </a>
    @endif
</div>
