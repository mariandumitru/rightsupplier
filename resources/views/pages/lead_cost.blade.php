<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-tr from-white via-blue-50 to-blue-100 dark:from-gray-900 dark:via-gray-950 dark:to-blue-950 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-4xl md:text-5xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('lead_costs.title') }}</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ __('lead_costs.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Pricing Cards Section -->
    <section class="relative bg-white dark:bg-gray-900 py-16 md:py-24 overflow-x-hidden">
        <div class="absolute inset-0 pointer-events-none select-none opacity-15">
            <div class="h-full w-full bg-gradient-to-br from-blue-50 via-transparent to-blue-100 dark:from-blue-950 dark:to-transparent"></div>
        </div>
        <div class="px-4 mx-auto max-w-screen-xl relative">
            <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-4">
                <!-- Pricing Card 1 -->
                <div class="flex flex-col p-8 text-center bg-white/90 dark:bg-gray-800/90 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-xl hover:shadow-2xl transition-all duration-200">
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('lead_costs.matches_count', ['min' => 1, 'max' => 3]) }}</h3>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold text-blue-700 dark:text-blue-400">€10</span>
                    </div>
                </div>
                <!-- Pricing Card 2 -->
                <div class="flex flex-col p-8 text-center bg-white/90 dark:bg-gray-800/90 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-xl hover:shadow-2xl transition-all duration-200">
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('lead_costs.matches_count', ['min' => 4, 'max' => 6]) }}</h3>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold text-blue-700 dark:text-blue-400">€18</span>
                    </div>
                </div>
                <!-- Pricing Card 3 -->
                <div class="flex flex-col p-8 text-center bg-white/90 dark:bg-gray-800/90 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-xl hover:shadow-2xl transition-all duration-200">
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('lead_costs.matches_count', ['min' => 7, 'max' => 10]) }}</h3>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold text-blue-700 dark:text-blue-400">€25</span>
                    </div>
                </div>
                <!-- Pricing Card 4 -->
                <div class="flex flex-col p-8 text-center bg-white/90 dark:bg-gray-800/90 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-xl hover:shadow-2xl transition-all duration-200">
                    <h3 class="mb-4 text-2xl font-semibold">{{ __('lead_costs.max_matches_count', ['max' => 10]) }}</h3>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold text-blue-700 dark:text-blue-400">€30</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Explanation Section -->
    <section class="bg-gradient-to-tr from-gray-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-950 dark:to-blue-950 py-16 md:py-24">
        <div class="px-4 mx-auto max-w-screen-xl">
            <div class="mx-auto max-w-screen-md text-center mb-12 lg:mb-16">
                <h2 class="mb-4 text-3xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('lead_costs.matches_simple') }}</h2>
            </div>
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-16">
                <!-- Single Match Explanation -->
                <div class="flex flex-col p-10 bg-white/90 dark:bg-gray-800/90 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h3 class="ml-4 text-xl font-bold dark:text-white">{{ __('lead_costs.single_match') }}</h3>
                    </div>
                    <p class="font-light text-gray-500 dark:text-gray-400">
                        {{ __('lead_costs.single_match_description') }}
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400 italic">{{ __('lead_costs.single_match_example') }}</p>
                        <p class="mt-1 text-sm font-light text-gray-500 dark:text-gray-400 italic">{{ __('lead_costs.single_match_example_2') }}</p>
                    </div>
                </div>
                <!-- Multiple Matches Explanation -->
                <div class="flex flex-col p-10 bg-white/90 dark:bg-gray-800/90 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="ml-4 text-xl font-bold dark:text-white">{{ __('lead_costs.multiple_matches') }}</h3>
                    </div>
                    <p class="font-light text-gray-500 dark:text-gray-400">
                        {{ __('lead_costs.multiple_matches_description') }}
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400 italic">{{ __('lead_costs.multiple_matches_example') }}</p>
                        <p class="mt-1 text-sm font-light text-gray-500 dark:text-gray-400 italic">{{ __('lead_costs.multiple_matches_example_2') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
