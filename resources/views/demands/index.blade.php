<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div class="text-center mb-10 md:mb-16">
                <h1 class="mb-4 text-md md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('demand.view_your_demands') }}</h1>
            </div>
            @if($demandsGrouped->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('demand.list_empty') }}</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('demand_categories') }}"
                               class="text-blue-500 font-bold">
                                {{ __('messages.click_here') }}
                            </a>
                            {{ __('messages.and_add_more') }}.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('demand_categories') }}"
                               class="text-blue-500 font-bold">
                                {{ __('messages.click_here') }}
                            </a>
                            {{ __('messages.and_add_more') }}.
                        </p>
                    </div>
                </section>

                @include('demands._table')
            @endif
        </div>
    </section>
</x-app-layout>
