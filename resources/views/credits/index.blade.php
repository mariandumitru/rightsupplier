<x-guest-layout :metaTitle="$metaTitle" :metaDescription="$metaDescription" :ogImage="$ogImage" :ogUrl="$ogUrl">
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ __('credit.headline') }}
            </h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ __('credit.subheadline') }}
            </p>
        </div>
    </section>

    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-xl">
            <div class="grid gap-8 lg:grid-cols-3">

                <!-- STARTER PACK -->
                <div
                    class="flex flex-col p-8 bg-white rounded-2xl border border-gray-200 shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white text-center">
                    <h3 class="mb-2 text-2xl font-bold">{{ __('credit.starter_pack.title') }}</h3>
                    <p class="mb-2 text-blue-600 dark:text-blue-400 text-sm font-bold uppercase tracking-wide">
                        {{ __('credit.starter_pack.tagline') }}
                    </p>
                    <p class="mb-4 text-gray-700 dark:text-gray-300 text-base">{{ __('credit.starter_pack.body') }}</p>
                    <p class="mb-4 text-green-600 dark:text-green-400 font-semibold">{{ __('credit.starter_pack.save') }}</p>
                    <div class="flex justify-center items-center my-6">
                        <span class="mr-2 text-4xl font-extrabold">€45</span>
                        <span class="text-gray-500 dark:text-gray-400 text-lg">/ 50 {{ __('credit.credits') }}</span>
                    </div>
                    <a href="{{ Auth::check() ? route('credits.checkout', ['price' => 45]) : route('register') }}"
                       class="w-full mt-auto text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-base px-6 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-all duration-200">
                        {{ __('credit.starter_pack.cta') }}
                    </a>
                </div>

                <!-- GROWTH PACK -->
                <div
                    class="relative flex flex-col p-8 bg-white rounded-2xl border-2 border-blue-600 shadow-xl dark:bg-gray-800 dark:border-blue-500 dark:text-white text-center">
                    <div class="absolute top-0 right-0 -mt-3 me-3">
                        <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase">
                            {{ __('Popular') }}
                        </span>
                    </div>
                    <h3 class="mb-2 text-2xl font-bold">{{ __('credit.growth_pack.title') }}</h3>
                    <p class="mb-2 text-blue-600 dark:text-blue-400 text-sm font-bold uppercase tracking-wide">
                        {{ __('credit.growth_pack.tagline') }}
                    </p>
                    <p class="mb-4 text-gray-700 dark:text-gray-300 text-base">{{ __('credit.growth_pack.body') }}</p>
                    <p class="mb-4 text-green-600 dark:text-green-400 font-semibold">{{ __('credit.growth_pack.save') }}</p>
                    <div class="flex justify-center items-center my-6">
                        <span class="mr-2 text-4xl font-extrabold">€80</span>
                        <span class="text-gray-500 dark:text-gray-400 text-lg">/ 100 {{ __('credit.credits') }}</span>
                    </div>
                    <a href="{{ Auth::check() ? route('credits.checkout', ['price' => 80]) : route('register') }}"
                       class="w-full mt-auto text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-base px-6 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-all duration-200">
                        {{ __('credit.growth_pack.cta') }}
                    </a>
                </div>

                <!-- PRO PACK -->
                <div
                    class="flex flex-col p-8 bg-white rounded-2xl border border-gray-200 shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white text-center">
                    <h3 class="mb-2 text-2xl font-bold">{{ __('credit.pro_pack.title') }}</h3>
                    <p class="mb-2 text-blue-600 dark:text-blue-400 text-sm font-bold uppercase tracking-wide">
                        {{ __('credit.pro_pack.tagline') }}
                    </p>
                    <p class="mb-4 text-gray-700 dark:text-gray-300 text-base">{{ __('credit.pro_pack.body') }}</p>
                    <p class="mb-4 text-green-600 dark:text-green-400 font-semibold">{{ __('credit.pro_pack.save') }}</p>
                    <div class="flex justify-center items-center my-6">
                        <span class="mr-2 text-4xl font-extrabold">€350</span>
                        <span class="text-gray-500 dark:text-gray-400 text-lg">/ 500 {{ __('credit.credits') }}</span>
                    </div>
                    <a href="{{ Auth::check() ? route('credits.checkout', ['price' => 350]) : route('register') }}"
                       class="w-full mt-auto text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-base px-6 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-all duration-200">
                        {{ __('credit.pro_pack.cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
