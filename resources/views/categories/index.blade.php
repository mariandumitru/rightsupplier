<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :metaKeywords="$metaKeywords"
    :ogImage="$ogImage"
    :ogUrl="$ogUrl"
>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('categories.title') }}</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400">
                Explore a wide range of categories to find the exact suppliers your business needs.
            </p>
        </div>
    </section>

    <!-- Categories Grid Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                @foreach($allCategories as $category)
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
                       class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <!-- Category Image -->
                        <div class="aspect-w-16 aspect-h-9">
                            <img class="w-full h-full object-cover" src="{{ url($category->image_url) }}"
                                 alt="Image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </div>

                        <!-- Category Content -->
                        <div class="p-4 md:p-5">
                            <h2 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                {{ App::isLocale('ro') ? $category->name_ro : $category->name }}
                            </h2>
                            <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                {{ App::isLocale('ro') ? $category->description_ro : $category->description }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="mt-12 md:mt-16">
                {{ $allCategories->links() }}
            </div>
        </div>
    </section>
</x-guest-layout>
