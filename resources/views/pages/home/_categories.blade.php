<section class="bg-white dark:bg-gray-900 py-10">
    <div class="max-w-7xl mx-auto px-4">

        <div class="mb-20">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-4 text-center">
                {{ __('landing.categories.headline') }}
            </h2>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight mb-4">
                {{ __('landing.categories.subheadline') }}
            </h2>

        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-8">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
                   class="group block rounded-3xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/60 shadow-md hover:shadow-2xl hover:border-blue-300 dark:hover:border-blue-500 transform hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="relative">
                        <img
                                class="w-full h-44 sm:h-52 object-cover transition-transform duration-300 group-hover:scale-105"
                                src="{{ url($category->image_url) }}"
                                alt="image for {{ $category->displayName() }}">
                    </div>
                    <div class="p-5">
                        <h3 class="text-gray-900 dark:text-white text-lg font-bold truncate">
                            {{ $category->displayName() }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-20">
            <a href="{{ route('demand_categories') }}"
               class="inline-flex items-center justify-center px-10 py-4 rounded-2xl bg-blue-600 text-white text-lg font-semibold shadow-xl hover:bg-blue-700 hover:scale-105 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 transition-all duration-300">
                {{ __('landing.categories.explore_categories') }}
            </a>
        </div>
    </div>
</section>
