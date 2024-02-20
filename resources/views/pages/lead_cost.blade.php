<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.maximize_reach_with_flexible_credits') }}</h2>
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">{{ __('messages.invest_in_credits') }}</p>
            </div>
            <div class="space-y-8 lg:grid lg:grid-cols-4 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">{{ __('messages.starter_pack') }}</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.starter_pack_description') }}</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('invest') }} <span
                            class="font-bold">€45</span> {{ __('messages.and_receive') }} <span
                            class="font-bold">50 {{ __('credits') }} </span> {{ __('messages.begin_acquisition_journey') }}
                    </p>
                    <p class="text-gray-500 font-bold my-4">
                        {{ __('messages.starter_pack_example') }}
                    </p>
                    <div class="flex justify-center items-baseline my-4">
                        <span class="text-2xl font-extrabold dark:text-gray-400">Є45 / 50 {{ __('credits') }}</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button"
                    >
                        @if(\Illuminate\Support\Facades\Auth::check())
                            <a href="{{ route('credits.checkout-45') }}">Get 50 {{ __('credits') }} for 45 eur</a>
                        @else
                            <a href="{{ route('register') }}">{{ __('messages.register_get_bonus') }}</a>
                        @endif
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Growth Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Scale up your outreach with our Growth Pack.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">For just <span
                            class="font-bold">€80</span>, you'll gain <span
                            class="font-bold">100 credits</span> and explore new opportunities.
                    </p>
                    <p class="text-gray-500 font-bold my-4">
                        Buy leads for 20% less. Eg: instead of paying Є20 for a lead, with 20 credits you will pay Є16
                    </p>
                    <div class="flex justify-center items-baseline my-4">
                        <span class="text-2xl font-extrabold dark:text-gray-400">Є80 / 100 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button"
                    >
                        @if(\Illuminate\Support\Facades\Auth::check())
                            <a href="{{ route('credits.checkout-80') }}">Get 100 credits for 80 eur</a>
                        @else
                            <a href="{{ route('register') }}">{{ __('messages.register_get_bonus') }}</a>
                        @endif
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Pro Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Unleash the full potential of your network with our Pro Pack.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">For<span
                            class="font-bold">€350</span>, you'll secure <span
                            class="font-bold">500 credits</span> and engage with a diverse range of leads.
                    </p>
                    <p class="text-gray-500 font-bold my-2">
                        Buy leads for 30% less. Eg: instead of paying Є20 for a lead, with 20 credits you will pay Є14
                    </p>
                    <div class="flex justify-center items-baseline my-3">
                        <span class="text-2xl font-extrabold dark:text-gray-400">Є350 / 500 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button"
                    >
                        @if(\Illuminate\Support\Facades\Auth::check())
                            <a href="{{ route('credits.checkout-350') }}">Get 500 credits for 350 eur</a>
                        @else
                            <a href="{{ route('register') }}">{{ __('messages.register_get_bonus') }}</a>
                        @endif
                    </button>
                </div>
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Pro Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Unleash the full potential of your network with our Pro Pack.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">For<span
                            class="font-bold">€350</span>, you'll secure <span
                            class="font-bold">500 credits</span> and engage with a diverse range of leads.
                    </p>
                    <p class="text-gray-500 font-bold my-2">
                        Buy leads for 30% less. Eg: instead of paying Є20 for a lead, with 20 credits you will pay Є14
                    </p>
                    <div class="flex justify-center items-baseline my-3">
                        <span class="text-2xl font-extrabold dark:text-gray-400">Є350 / 500 credits</span>
                    </div>
                    <button
                        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                        type="button"
                    >
                        @if(\Illuminate\Support\Facades\Auth::check())
                            <a href="{{ route('credits.checkout-350') }}">Get 500 credits for 350 eur</a>
                        @else
                            <a href="{{ route('register') }}">{{ __('messages.register_get_bonus') }}</a>
                        @endif
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
