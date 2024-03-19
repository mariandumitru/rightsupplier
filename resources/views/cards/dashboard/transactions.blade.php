<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('dashboard.my_transactions') }}</h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/transactions.webp"
                 alt="my products and services image">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">You will be able to view your transactions history once you add your company details</p>
        </a>
    @else
        <a href="{{ route('purchases.index') }}">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('dashboard.my_transactions') }}</h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/transactions.webp"
                 alt="my products and services image">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">
                <span
                    class="font-bold">{{ __('dashboard.available') }}:</span> {{ $company ? $company->purchases->count() : 0 }}
            </p>
        </a>
    @endif
</div>
