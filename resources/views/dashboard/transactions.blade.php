<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('dashboard.my_transactions') }}</h1>
        <img class="w-full h-auto object-cover"
             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/transactions.webp"
             alt="my products and services image">
        <p class="md:block text-xs md:text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('dashboard.view_transactions_after_company_details') }}</p>
    @else
        <a href="{{ route('purchases.index') }}">
            <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('dashboard.my_transactions') }}</h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/transactions.webp"
                 alt="my products and services image">
            <p class="md:block text-xs md:text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-2 px-2">
                <span
                    class="font-bold">{{ __('dashboard.available') }}:</span> {{ $company ? $company->purchases->count() : 0 }}
            </p>
        </a>
    @endif
</div>
