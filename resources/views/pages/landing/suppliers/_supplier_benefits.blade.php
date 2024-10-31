<div class="items-center gap-8 lg:grid lg:grid-cols-2 xl:gap-16">
    <div class="text-gray-500 sm:text-lg dark:text-gray-400">
        <h2 class="mb-4 text-xl md:text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ __('landing.benefits.title') }}</h2>
        <img class="block md:hidden w-full mb-4 rounded-lg" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/supplier_2.webp" alt="dashboard feature image">
        <p class="mb-8 font-bold lg:text-xl">{{ __('landing.benefits.subtitle') }}</p>

        <ul role="list" class="pt-8 space-y-5 border-t border-gray-200 my-7 dark:border-gray-700">
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.benefits.benefit_1') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.benefits.benefit_2') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.benefits.benefit_3') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">
                    {{ __('landing.benefits.benefit_4') }}
                    <a href="{{ route('offering_categories') }}"
                       class="inline-flex items-center justify-center w-full px-1 py-1 text-sm font-medium text-center text-white border border-gray-200 rounded-lg sm:w-auto bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800"
                    >
                        <svg class="w-6 h-6 text-white dark:text-white mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21v-9m3-4H7.5a2.5 2.5 0 1 1 0-5c1.5 0 2.875 1.25 3.875 2.5M14 21v-9m-9 0h14v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8ZM4 8h16a1 1 0 0 1 1 1v3H3V9a1 1 0 0 1 1-1Zm12.155-5c-3 0-5.5 5-5.5 5h5.5a2.5 2.5 0 0 0 0-5Z"/>
                        </svg>
                        {{ __('landing.benefits.offering_20_credits') }}
                    </a>
                    {{ __('landing.benefits.unlock_opportunities') }}
                </span>
            </li>
        </ul>
    </div>
    <img hidden class="w-full mb-4 rounded-lg lg:mb-0 lg:flex" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/supplier_2.webp" alt="dashboard feature image">
</div>
