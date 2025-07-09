<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :ogImage="$ogImage"
    :ogUrl="$ogUrl"
>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ $category->displayName() }}
            </h1>
            <h2 class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ $category->displayDescription() }}
            </h2>
            <a href="{{ route('categories.index') }}"
               class="mt-8 inline-flex items-center justify-center text-lg font-medium text-blue-600 dark:text-blue-400 hover:underline">
                <svg class="w-4 h-4 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 5H1m0 0l4 4M1 5l4-4" />
                </svg>
                {{ __('categories.go_to_all_categories') }}
            </a>
        </div>
    </section>

    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                @foreach($category->subcategories as $subcategory)
                    <div
                        class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden shadow-sm">

                        <div class="aspect-w-16 aspect-h-9">
                            <img class="w-full h-full object-cover" src="{{ url($subcategory->image_url) ?? '' }}"
                                 alt="Image for  {{ $category->displayName() }}">
                        </div>

                        <div class="p-4 md:p-5">
                            <h2 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate">
                                {{ $subcategory->displayName() }}
                            </h2>
                            <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                {{ $subcategory->displayDescription() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
