<x-guest-layout>
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-10 lg:px-6">
        <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
            <h1 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('lead_costs.title') }}</h1>
            <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">{{ __('lead_costs.subtitle') }}</p>
        </div>
    </div>
    <div class="flex items-center justify-center">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4">
            <!-- 1 card -->
            <div class="relative bg-white py-6 px-6 rounded-3xl w-64 my-4 shadow-xl">
                <div class="mt-8">
                    <p class="text-xl font-semibold my-2">{{ __('lead_costs.matches_count', ['min' => 1, 'max' => 3]) }}</p>
                    <div class="border-t-2"></div>
                        <div class="my-2">
                            <p class="font-semibold text-base mb-2">10 eur</p>
                        </div>
                </div>
            </div>

            <!-- 2 card -->
            <div class="relative bg-white py-6 px-6 rounded-3xl w-64 my-4 shadow-xl">
                <div class="mt-8">
                    <p class="text-xl font-semibold my-2">{{ __('lead_costs.matches_count', ['min' => 4, 'max' => 6]) }}</p>
                    <div class="border-t-2 "></div>

                        <div class="my-2">
                            <p class="font-semibold text-base mb-2">18 eur</p>
                        </div>
                </div>
            </div>

            <!-- 3 card -->
            <div class="relative bg-white py-6 px-6 rounded-3xl w-64 my-4 shadow-xl">
                <div class="mt-8">
                    <p class="text-xl font-semibold my-2">{{ __('lead_costs.matches_count', ['min' => 7, 'max' => 10]) }}</p>
                    <div class="border-t-2 "></div>

                        <div class="my-2">
                            <p class="font-semibold text-base mb-2">25 eur</p>
                        </div>
                </div>
            </div>

            <!-- 4 card -->
            <div class="relative bg-white py-6 px-6 rounded-3xl w-64 my-4 shadow-xl">
                <div class="mt-8">
                    <p class="text-xl font-semibold my-2">{{ __('lead_costs.max_matches_count', ['max' => 10]) }}</p>
                    <div class="border-t-2 "></div>
                        <div class="my-2">
                            <p class="font-semibold text-base mb-2">30 eur</p>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-10 lg:px-6">
    <div class="mx-auto max-w-screen-md text-left mb-8 lg:mb-12">
        <h2 class="mb-4 text-xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('lead_costs.matches_simple') }}</h2>
        <p class="font-light text-gray-500 dark:text-gray-400">
            <span class="text-gray-900 font-bold">{{ __('lead_costs.single_match') }}</span>{{ __('lead_costs.single_match_description') }}
        </p>
        <p class="font-light text-green-500 dark:text-gray-400 italic">{{ __('lead_costs.single_match_example') }}</p>
        <p class="mb-5 font-light text-green-500 dark:text-gray-400 italic">{{ __('lead_costs.single_match_example_2') }}</p>

        <p class="font-light text-gray-500 dark:text-gray-400">
            <span class="text-gray-900 font-bold">{{ __('lead_costs.multiple_matches') }}</span>{{ __('lead_costs.multiple_matches_description') }}
        </p>
        <p class="font-light text-green-500 dark:text-gray-400 italic">{{ __('lead_costs.multiple_matches_example') }}</p>
        <p class="mb-5 font-light text-green-500 dark:text-gray-400 italic">{{ __('lead_costs.multiple_matches_example_2') }}</p>
    </div>
    </div>
</x-guest-layout>
