<section class="bg-gray-50 dark:bg-gray-800">
    <div class="bg-gray-100 max-w-screen-xl px-4 py-8 mx-auto">
        <div class="items-center gap-8 xl:gap-16">
            <div class="text-gray-500 sm:text-lg dark:text-gray-400">
                <h2 class="mb-4 text-xl md:text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ __('landing.get_matched.title') }}</h2>
                <p class="mb-8 font-bold lg:text-xl">{{ __('landing.get_matched.subtitle') }}</p>

                <p class="mb-8 font-light lg:text-xl">{{ __('landing.get_matched.description_1') }}</p>
                <p class="mb-8 font-light lg:text-xl">
                    {{ __('landing.get_matched.description_2') }}
                    <a href="{{ route('offering_categories') }}" class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium text-center text-white border border-gray-200 rounded-lg sm:w-auto bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800">
                        <svg class="w-6 h-6 text-white dark:text-white mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21v-9m3-4H7.5a2.5 2.5 0 1 1 0-5c1.5 0 2.875 1.25 3.875 2.5M14 21v-9m-9 0h14v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8ZM4 8h16a1 1 0 0 1 1 1v3H3V9a1 1 0 0 1 1-1Zm12.155-5c-3 0-5.5 5-5.5 5h5.5a2.5 2.5 0 0 0 0-5Z"/>
                        </svg>{{ __('landing.get_matched.offering_20_credits') }}
                    </a> {{ __('landing.get_matched.unlock_opportunities') }}
                </p>
            </div>
        </div>

    </div>
</section>
