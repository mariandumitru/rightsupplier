<div class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src='https://t3.ftcdn.net/jpg/02/38/24/72/240_F_238247257_niBD3SDBCgoH8QT6SXq1YK7zxUjc8krm.jpg'
                 alt="my products and services image" />
        </a>
    @else
        <a href="{{ route('demands.index') }}">
            <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src='https://t3.ftcdn.net/jpg/02/38/24/72/240_F_238247257_niBD3SDBCgoH8QT6SXq1YK7zxUjc8krm.jpg'
                 alt="my products and services image" />
        </a>
    @endif
    <div class="p-5">
            @if(is_null($company))
                <a role="link" aria-disabled="true">

                    <h3 class="text-xl font-bold tracking-tight text-gray-400">
                        My demands
                    </h3>
                    <p class="tracking-tight text-gray-500">You will be able to manage your demands once you add your company details</p>
                </a>
            @else
                <a href="{{ route('demands.index') }}">
                    <h3 class="text-xl font-bold tracking-tight text-indigo-500">
                        My demands
                    </h3>
            @endif
    </div>
</div>
