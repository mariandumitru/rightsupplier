<div class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            @else
    <a href="{{ route('purchases.index') }}">
        @endif
        <img class="w-3/4 h-3/5 rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{ url('/images/orders_history.png') }}"
             alt="my products and services image" />
        <div class="p-5">
            <div class="p-5">
                @if(is_null($company))
                    <a role="link" aria-disabled="true">
                        @else
                <a href="{{ route('purchases.index') }}">
                    @endif
                    <h3 class="text-xl font-bold tracking-tight {{ is_null($company) ? 'text-gray-400' : 'text-indigo-500' }}">
                        {{ __('dashboard.purchases_history') }}
                    </h3>
                </a>
                <p class="text-gray-500 dark:text-gray-400"><span
                        class="font-bold">{{ __('dashboard.available') }}:</span> {{ $company ? $company->purchases->count() : 0 }}</p>
                            @if(is_null($company))
                                <p class="tracking-tight text-gray-500">You will be able to view your purchases history once you add your company details</p>
                @endif
            </div>
        </div>
    </a>
</div>
