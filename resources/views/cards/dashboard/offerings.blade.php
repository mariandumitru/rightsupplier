<div
    class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            @else
                <a href="{{ route('offerings.index') }}">
                    @endif
                    <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{ $imagePath}}"
                         alt="my products and services image" />
                    <div class="p-5">
                        <div class="p-5">
                            @if(is_null($company))
                                <a role="link" aria-disabled="true">
                                    @else
                                        <a href="{{ route('offerings.index') }}">
                                            @endif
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
