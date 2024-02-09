<x-guest-layout>
    @include('pages.home._hero')

    <div class="px-4 mx-auto max-w-screen-xl">
        <section class="bg-white dark:bg-gray-900">
            <div class="px-4 mx-auto max-w-screen-xl">
                <div class="grid grid-cols-2 md:grid-cols-2 gap-2 md:gap-8">
                    @include('pages.home._suppliers_advantages')
                    @include('pages.home._buyers_advantages')
                </div>
            </div>
        </section>

        <section class="bg-white dark:bg-gray-900">
            <div class="px-4 mx-auto max-w-screen-xl">
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                        <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('messages.why_choose_platform') }}?</h2>
                    </div>
                </section>
                <div class="grid grid-cols-2 md:grid-cols-2 gap-2 md:gap-8">
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('messages.efficient_matchmaking') }}</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/homepage/match_deman_supply.webp"
                             alt="supply">
                        <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('messages.algorithms_connect_suppliers') }}</p>
                    </div>
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('messages.diverse_network') }}</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/homepage/diverse_network.webp"
                             alt="demand">
                        <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('messages.access_network') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-600 text-white">
            <div class="container mx-auto text-center">
                <h2 class="text-3xl font-bold mb-10">{{__('messages.transform_horeca_business')}}?</h2>
                <p class="text-xl mb-8">{{ __('messages.join_our_platform') }}</p>
                @if(\Illuminate\Support\Facades\Auth::check())
                    <a href="{{ route('pages.dashboard') }}"
                       class="bg-white hover:bg-gray-200 text-blue-600 font-bold py-2 px-4 rounded-full">
                        Go to your dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="bg-white hover:bg-gray-200 text-blue-600 font-bold py-2 px-4 rounded-full">
                        {{ __('messages.get_started') }}
                    </a>
                @endif
            </div>
        </section>
    </div>
</x-guest-layout>
