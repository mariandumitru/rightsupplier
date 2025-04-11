<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h1 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.update_demand') }}:</h1>
                    <div class="bg-green-50 dark:bg-gray-900">
                        <h2 class="mb-4 text-xs md:text-xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.click_on_demand_category') }}</h2>
                    </div>
                    @if($company)
                        <a href="{{ route('offerings.index') }}"
                           class="m-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            {{ __('offer.go_to_your_offer') }}
                        </a>
                    @else
                        @if($has_temp_demands)
                            <a href="{{ route('demand.temp.index') }}"
                               class="m-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >

                                {{ __('demand.tmp_demands_count', ['count' => $temp_demands_count]) }}

                            </a>
                        @endif
                    @endif
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                @foreach($allCategories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}">
                            <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-medium md:font-bold m-2 p-2">{{ App::isLocale('ro') ? $category->name_ro : $category->name}}</h2>
                            <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                 alt="image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
