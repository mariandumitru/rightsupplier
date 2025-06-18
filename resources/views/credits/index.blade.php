<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.maximize_reach_with_flexible_credits') }}</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ __('messages.invest_in_credits') }}
            </p>
        </div>
    </section>

    <!-- Redesigned Credit Packages Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-xl">
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">

                <!-- Starter Pack -->
                <div class="flex flex-col p-6 mx-auto w-full text-center text-gray-900 bg-white rounded-2xl border border-gray-200 shadow-sm dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">Starter Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.starter_pack_description') }}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">€45</span>
                        <span class="text-gray-500 dark:text-gray-400">/ 50 {{ __('messages.credits') }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-6">
                        {{ __('messages.starter_pack_example') }}
                    </p>
                    <a href="{{ Auth::check() ? route('credits.checkout-45') : route('register') }}" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ Auth::check() ? __('messages.get_credits', ['credits' => 50, 'amount' => 45]) : __('messages.register_get_bonus') }}
                    </a>
                </div>

                <!-- Growth Pack (Most Popular) -->
                <div class="relative flex flex-col p-6 mx-auto w-full text-center text-gray-900 bg-white rounded-2xl border-2 border-blue-600 shadow-xl dark:border-blue-500 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <div class="absolute top-0 right-0 -mt-3 me-3">
                        <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase">Popular</span>
                    </div>
                    <h3 class="mb-4 text-2xl font-semibold">Growth Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.for_just') }} <span class="font-bold">€80</span>, {{ __('messages.you_will_gain') }} <span class="font-bold">100 {{ __('messages.credits') }}</span></p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">€80</span>
                        <span class="text-gray-500 dark:text-gray-400">/ 100 {{ __('messages.credits') }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-6">
                        {{ __('messages.growth_pack_example') }}
                    </p>
                    <a href="{{ Auth::check() ? route('credits.checkout-80') : route('register') }}" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ Auth::check() ? __('messages.get_credits', ['credits' => 100, 'amount' => 80]) : __('messages.register_get_bonus') }}
                    </a>
                </div>

                <!-- Pro Pack -->
                <div class="flex flex-col p-6 mx-auto w-full text-center text-gray-900 bg-white rounded-2xl border border-gray-200 shadow-sm dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">Pro Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.for') }} <span class="font-bold">€350</span>, {{ __('messages.you_will_secure') }} <span class="font-bold">500 {{ __('messages.credits') }}</span></p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">€350</span>
                        <span class="text-gray-500 dark:text-gray-400">/ 500 {{ __('messages.credits') }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-6">
                        {{ __('messages.pro_pack_example') }}
                    </p>
                    <a href="{{ Auth::check() ? route('credits.checkout-350') : route('register') }}" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ Auth::check() ? __('messages.get_credits', ['credits' => 500, 'amount' => 350]) : __('messages.register_get_bonus') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
