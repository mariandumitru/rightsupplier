<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2"> {{ __('dashboard.top_up_credit') }}</h1>
            <img class="w-full h-auto object-cover" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/credit.webp" alt="leads">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">
               Add your company details and get your 20 credits signup bonus
            </p>
        </a>
    @else
        <a href="{{ route('pages.credits') }}">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2"> {{ __('dashboard.top_up_credit') }}</h1>
            <img class="w-full h-auto object-cover" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/credit.webp" alt="leads">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">
                <span class="font-bold">{{ __('messages.available_credits') }}:</span> {{ $company->credits }}
            </p>
        </a>
    @endif
</div>
