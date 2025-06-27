<x-guest-layout>
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('categories.update_demand') }}:</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400">
                {{ __('categories.click_on_demand_category') }}
            </p>
            @if($company)
                <a href="{{ route('demands.index') }}"
                   class="m-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                >
                    {{ __('demand.view_your_demands') }}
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
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                @foreach($allCategories as $category)
                    @if(!$category->hasSubcategories())
                        <a href="#"
                           class="group block bg-gray-300 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden">
                            <div class="aspect-w-16 aspect-h-9 relative">
                                <img class="w-full h-full object-cover"
                                     src="{{ url($category->image_url) }}"
                                     alt="Image for {{ $category->displayName() }}">
                                <div class="absolute inset-0 bg-white bg-opacity-40 cursor-not-allowed"></div>
                            </div>

                            <div class="p-4 md:p-5">
                                <h2 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate">
                                    {{ $category->displayName() }}
                                </h2>
                                <p class="mt-1 text-lg font-bold italic text-gray-500 dark:text-gray-400 line-clamp-2">
                                    {{ __('common.coming_soon') }}
                                </p>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}"
                           class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="aspect-w-16 aspect-h-9">
                                <img class="w-full h-full object-cover" src="{{ url($category->image_url) }}"
                                     alt="Image for {{ $category->displayName() }}">
                            </div>
                            <div class="p-4 md:p-5">
                                <h2 class="text-blue-500 dark:text-white text-base md:text-lg font-bold truncate group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $category->displayName() }}
                                </h2>
                                <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                    {{ $category->displayDescription() }}
                                </p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
