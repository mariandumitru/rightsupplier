<div class="items-center bg-gray-50 rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700">
    <a href="{{ route('pages.credits') }}">
        <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{ $imagePath}}"
             alt="my products and services image" />
        <div class="p-5">
            <div class="p-5">
                <a href="{{ route('pages.credits') }}">
                    <h3 class="text-xl font-bold tracking-tight text-indigo-500">
                        Top up your credits
                    </h3>
                </a>
                <p class="text-gray-500 dark:text-gray-400"><span class="font-bold">Available credits:</span> {{ $company ? $company->credits : 'add your company details and get your 100 credits signup bonus'}}</p>
            </div>
        </div>
    </a>
</div>
