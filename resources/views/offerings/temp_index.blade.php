<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-4 px-4 mx-auto max-w-screen-xl">
            <div class="text-center">
                <h1 class="mb-4 text-sm md:text-2xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('offer.view_your_categories') }}</h1>
            </div>
            @if($offerings->count() === 0)
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('offer.offerings_list_empty') }}.</p>
                    <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                        <a href="{{ route('offering_categories') }}"
                           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            {{ __('categories.add_from_more_categories') }}
                        </a>
                    </p>
                </div>

            @else
                <div class="py-4 px-4 mx-auto max-w-screen-md">
                    <p class="text-center text-gray-500 dark:text-gray-400 mr-5">
                        <a href="{{ route('offering_categories') }}"
                           class="inline-flex items-center font-medium text-blue-600 dark:text-blue-500 hover:underline">
                            {{ __('categories.browse_more_categories') }}
                            <svg class="w-4 h-4 ms-2 rtl:rotate-180" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </a>
                    </p>
                    <p class="mb-4 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                        @include('offerings._create_account')
                    </p>
                </div>
                @include('offerings._table')
            @endif
        </div>
    </section>
</x-app-layout>
