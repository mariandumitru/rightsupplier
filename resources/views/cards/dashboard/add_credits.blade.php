<div
    class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            @else
                <a href="{{ route('pages.credits') }}">
                    @endif
                    <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg"
                         src='https://t3.ftcdn.net/jpg/05/98/59/38/240_F_598593879_SNPdqN2JRxyKrlJNWUGbz3yIQxc6BdqZ.jpg'
                         alt="my products and services image" />
                    <div class="p-5">
                        <div class="p-5">
                            @if(is_null($company))
                                <a role="link" aria-disabled="true">
                                    @else
                                        <a href="{{ route('pages.credits') }}">
                                            @endif
                                            <h3 class="text-xl font-bold tracking-tight {{ is_null($company) ? 'text-gray-400' : 'text-indigo-500' }}">
                                                {{ __('dashboard.top_up_credit') }}
                                            </h3>
                                        </a>
                                        <p class="text-gray-500 dark:text-gray-400 mb-6"><span
                                                class="font-bold">{{ __('messages.available_credits') }}:</span> {{ $company ? $company->credits : 'add your company details and get your 100 credits signup bonus'}}
                                        </p>
                                        @if(is_null($company))
                                            <p class="tracking-tight text-gray-500">{{ __('dashboard.top_up_credit_after_company_details') }}</p>
                            @endif
                        </div>
                    </div>
                </a>
</div>
