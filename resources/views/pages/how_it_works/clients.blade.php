<x-guest-layout>
    <!-- Page Header with Tabs -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.how_it_works') }}</h1>
            <!-- Shared Header for Tabs -->
            @include('pages.how_it_works._header')
        </div>
    </section>

    <!-- Steps Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-md">
            <div class="space-y-12">
                <!-- Step 1 -->
                <div class="flex gap-6">
                    <div class="flex flex-col items-center">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-600 text-white font-bold text-xl">1</div>
                        <div class="w-px h-full bg-gray-200 dark:bg-gray-700 mt-4"></div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ ucfirst(__('messages.create_account')) }}</h3>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400 mb-4">{{ __('messages.simple_register') }}</p>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                            {{ __('messages.create_account') }}
                        </a>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-6">
                    <div class="flex flex-col items-center">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-600 text-white font-bold text-xl">2</div>
                        <div class="w-px h-full bg-gray-200 dark:bg-gray-700 mt-4"></div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('company.add_company_details') }}</h3>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400">{{ __('messages.provide_details.buyer') }}</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-6">
                    <div class="flex flex-col items-center">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-600 text-white font-bold text-xl">3</div>
                        <div class="w-px h-full bg-gray-200 dark:bg-gray-700 mt-4"></div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('messages.add_demand') }}</h3>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400">{{ __('messages.how_to_add_demand') }}</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex gap-6">
                    <div class="flex flex-col items-center">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-600 text-white font-bold text-xl">4</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('messages.get_offers') }}</h3>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400">{{ __('messages.how_to_get_offers') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
