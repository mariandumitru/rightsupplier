<div
    class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    <a href="{{ is_null($company) ? 'role="link" aria-disabled="true"' : route('offerings.index') }}">
        <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{ $imagePath}}"
             alt="my products and services image" />
        <div class="p-5">
            <div class="p-5">
                <a href="{{ is_null($company) ? 'role="link" aria-disabled="true"' : route('offerings.index') }}">
                    <h3 class="text-xl font-bold tracking-tight {{ is_null($company) ? 'text-gray-400' : 'text-indigo-500' }}">My offerings
                    </h3>
                    @if(is_null($company))
                        <p class="tracking-tight text-gray-500">You will be able to manage your offerings once you add your company details</p>
                    @endif
                </a>
            </div>
        </div>
    </a>
</div>
