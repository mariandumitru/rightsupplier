<div class="items-center gap-2 lg:grid lg:grid-cols-2 bg-gray-50 dark:bg-gray-800 rounded-r-lg p-5">
    <img hidden class="w-full mb-4 rounded-lg lg:mb-0 lg:flex" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/client.webp" alt="restaurant image">
    <div class="text-gray-500 sm:text-lg dark:text-gray-400">
        <h2 class="mb-4 text-xl md:text-3xl font-extrabold tracking-tight text-purple-500 dark:text-white">{{ __('landing.client_benefits.title') }}</h2>
        <img class="block md:hidden w-full mb-4 rounded-lg" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/supplier_2.webp" alt="dashboard feature image">

        <ul role="list" class="pt-8 space-y-5 border-t border-gray-200 my-7 dark:border-gray-700">
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.client_benefits.benefit_1') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.client_benefits.benefit_2') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">{{ __('landing.client_benefits.benefit_3') }}</span>
            </li>
            <li class="flex space-x-3">
                <svg class="flex-shrink-0 w-5 h-5 text-purple-500 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-base font-medium leading-tight text-gray-900 dark:text-white">
                    {{ __('landing.client_benefits.benefit_4') }}
                </span>

            </li>
            <li class="flex space-x-3">
                <a href="{{ route('demand_categories') }}"
                   class="inline-flex items-center justify-center w-full px-5 py-3 mb-2 mr-2 text-sm font-medium text-white bg-purple-500 border border-gray-200 rounded-lg sm:w-auto focus:outline-none hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                >
                    <svg class="w-6 h-6 text-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z"/>
                    </svg>
                    {{ __('landing.add_demand') }}
                </a>
            </li>
        </ul>
    </div>
</div>
