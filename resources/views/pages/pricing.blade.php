<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.transparent_pricing') }}</h2>
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">{{ __('messages.structured_pricing') }}</p>
            </div>
            <div class="space-y-8 lg:grid lg:grid-cols-4 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.focused_range') }}</h3>
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('messages.one_to_three_categories') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.price_reflects_targeted_nature') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є10</span>
                        <span class="text-gray-500 dark:text-gray-400">/lead</span>
                    </div>
                    <!-- List -->
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.moderate_range') }}</h3>
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('messages.four_to_six_categories') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.priced_for_wider_interest_range') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є18</span>
                        <span class="text-gray-500 dark:text-gray-400">/lead</span>
                    </div>
                    <!-- List -->
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.extended_range') }}</h3>
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('messages.seven_to_ten_categories') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.leads_with_broad_scope') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є25</span>
                        <span class="text-gray-500 dark:text-gray-400">/lead</span>
                    </div>
                    <!-- List -->
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.full_spectrum') }}</h3>
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('messages.ten_plus_categories') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.lead_with_extensive_needs') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є30</span>
                        <span class="text-gray-500 dark:text-gray-400">/lead</span>
                    </div>
                    <!-- List -->
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.maximize_reach_with_flexible_credits') }}</h2>
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">{{ __('messages.invest_in_credits') }}</p>
            </div>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.starter_pack') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.starter_pack_description') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є10</span>
                        <span class="text-xl text-gray-500 dark:text-gray-400">/20 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button">
                        <a href="{{ route('credits.checkout', ['price' => 10]) }}">{{ __('messages.twenty_credits_for_ten_euros') }}</a>
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.growth_pack') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.growth_pack_description') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є20</span>
                        <span class="text-gray-500 dark:text-gray-400">/50 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button">
                        <a href="{{ route('credits.checkout', ['price' => 20]) }}">{{ __('messages.fifty_credits_for_twenty_euros') }}</a>
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.pro_pack') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.pro_pack_description') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є50</span>
                        <span class="text-gray-500 dark:text-gray-400">/200 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button">
                        <a href="{{ route('credits.checkout', ['price' => 50]) }}">{{ __('messages.two_hundred_credits_for_fifty_euros') }}</a>
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
