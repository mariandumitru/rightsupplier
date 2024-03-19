<div
    class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src='https://t4.ftcdn.net/jpg/05/42/82/29/240_F_542822957_OD6f7AGzx8eQ0mv3lvsvWHmHOR4ZDU7m.jpg'
                 alt="my products and services image" />
        </a>
    @else
        <a href="{{ route('offerings.index') }}">
            <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src='https://t4.ftcdn.net/jpg/05/42/82/29/240_F_542822957_OD6f7AGzx8eQ0mv3lvsvWHmHOR4ZDU7m.jpg'
                 alt="my products and services image" />
        </a>
    @endif
    <div class="p-5">
        <div class="p-5">
            @if(is_null($company))
                <a role="link" aria-disabled="true">
                    <h3 class="text-xl font-bold tracking-tight text-gray-400">{{ __('dashboard.my_products_and_services') }}
                    </h3>
                    <p class="tracking-tight text-gray-500">You will be able to manage your offerings once you add your company details</p>
                </a>
            @else
                <a href="{{ route('offerings.index') }}">
                    <h3 class="text-xl font-bold tracking-tight text-indigo-500">{{ __('dashboard.my_products_and_services') }}</h3>
                </a>
            @endif
        </div>
    </div>
</div>
