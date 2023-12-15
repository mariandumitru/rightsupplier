<div class="items-center bg-gray-50 rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700">
    <a href="{{ route('purchases.index') }}">
        <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{ $imagePath}}"
             alt="my products and services image" />
        <div class="p-5">
            <div class="p-5">
                <a href="{{ route('purchases.index') }}">
                    <h3 class="text-xl font-bold tracking-tight text-indigo-500">
                        Purchases history
                    </h3>
                </a>
                <p class="text-gray-500 dark:text-gray-400"><span
                        class="font-bold">Purchases count:</span> {{ $company ? $company->purchases->count() : 0 }}</p>
            </div>
        </div>
    </a>
</div>
